@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ကိုယ်ရေးအချက်အလက် ပြင်ဆင်ရန်</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item" aria-current="page">ကိုယ်ရေးအချက်အလက် ပြင်ဆင်ရန်</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="profile-edit-wrapper">

            {{-- ========================================================= --}}
            {{-- Profile Information --}}
            {{-- ========================================================= --}}

            <div class="profile-form-card">

                <div class="profile-form-header">
                    <div class="header-icon">
                        <i class="fa-solid fa-user-gear"></i>
                    </div>

                    <div>
                        <h4 class=" text-white">ကိုယ်ရေးအချက်အလက်</h4>
                        <p>ကိုယ်ရေးအချက်အလက်များကို ပြင်ဆင်နိုင်ပါသည်။</p>
                    </div>
                </div>


                <div class="profile-form-body">

                    <form action="{{ route('admin#update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">


                            {{-- ================================================= --}}
                            {{-- Name --}}
                            {{-- ================================================= --}}

                            <div class="col-md-6 mb-4">

                                <label class="profile-input-label">
                                    <i class="fa-solid fa-user"></i>
                                    အမည်
                                </label>

                                <div class="profile-input-wrapper">

                                    <i class="fa-solid fa-user input-icon"></i>

                                    <input type="text" name="name" value="{{ old('name', Auth::user()->name ?? '') }}"
                                        class="form-control profile-input @error('name') is-invalid @enderror"
                                        placeholder="အမည် ထည့်သွင်းပါ">

                                </div>

                                @error('name')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>



                            {{-- ================================================= --}}
                            {{-- Email --}}
                            {{-- ================================================= --}}

                            <div class="col-md-6 mb-4">

                                <label class="profile-input-label">
                                    <i class="fa-solid fa-envelope"></i>
                                    အီးမေးလ်
                                </label>

                                <div class="profile-input-wrapper">

                                    <i class="fa-solid fa-envelope input-icon"></i>

                                    <input type="email" name="email"
                                        value="{{ old('email', Auth::user()->email ?? '') }}"
                                        class="form-control profile-input @error('email') is-invalid @enderror"
                                        placeholder="အီးမေးလ် ထည့်သွင်းပါ">

                                </div>

                                @error('email')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>



                            {{-- ================================================= --}}
                            {{-- Phone --}}
                            {{-- ================================================= --}}

                            <div class="col-md-6 mb-4">

                                <label class="profile-input-label">
                                    <i class="fa-solid fa-phone"></i>
                                    ဖုန်းနံပါတ်
                                </label>

                                <div class="profile-input-wrapper">

                                    <i class="fa-solid fa-phone input-icon"></i>

                                    <input type="text" name="phone"
                                        value="{{ old('phone', Auth::user()->phone ?? '') }}"
                                        class="form-control profile-input @error('phone') is-invalid @enderror"
                                        placeholder="ဖုန်းနံပါတ် ထည့်သွင်းပါ">

                                </div>

                                @error('phone')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>



                            {{-- ================================================= --}}
                            {{-- Profile Image --}}
                            {{-- ================================================= --}}

                            <div class="col-md-6 mb-4">

                                <label class="profile-input-label">
                                    <i class="fa-solid fa-image"></i>
                                    ကိုယ်ရေးအချက်အလက်ပုံ
                                </label>

                                <div class="profile-image-upload">

                                    <div class="profile-preview">

                                        @if (Auth::user()->profile)
                                            <img id="profilePreview"
                                                src="{{ asset('AdminProfileImg/' . Auth::user()->profile) }}"
                                                alt="Profile Image">
                                        @else
                                            <div id="profilePlaceholder">
                                                <i class="fa-solid fa-user"></i>
                                            </div>

                                            <img id="profilePreview" src="" alt="Profile Image"
                                                style="display:none;">
                                        @endif

                                    </div>

                                    <div class="profile-upload-content">

                                        <label for="profile_image" class="upload-button">

                                            <i class="fa-solid fa-cloud-arrow-up"></i>

                                            ပုံရွေးချယ်ရန်

                                        </label>

                                        <input type="file" name="profile_image" id="profile_image" class="d-none"
                                            accept="image/*">

                                        <small>
                                            JPG, JPEG, PNG ဖိုင်များ အသုံးပြုနိုင်ပါသည်။
                                        </small>

                                    </div>

                                </div>

                                @error('profile_image')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>



                            {{-- ================================================= --}}
                            {{-- Address --}}
                            {{-- ================================================= --}}

                            <div class="col-md-12 mb-4">

                                <label class="profile-input-label">
                                    <i class="fa-solid fa-location-dot"></i>
                                    လိပ်စာ
                                </label>

                                <div class="profile-textarea-wrapper">

                                    <i class="fa-solid fa-location-dot textarea-icon"></i>

                                    <textarea name="address" rows="3" readonly
                                        class="form-control profile-textarea @error('address') is-invalid @enderror"
                                        placeholder="မြေပုံပေါ်တွင် တည်နေရာရွေးချယ်ပြီးနောက် လိပ်စာကို အလိုအလျောက် ဖြည့်ပေးပါမည်။">{{ old('address', Auth::user()->address ?? '') }}</textarea>

                                </div>

                                @error('address')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>



                            {{-- ================================================= --}}
                            {{-- Township --}}
                            {{-- ================================================= --}}

                            <div class="col-md-6 mb-4">

                                <label class="profile-input-label">
                                    <i class="fa-solid fa-city"></i>
                                    မြို့နယ်
                                </label>

                                <div class="profile-input-wrapper">

                                    <i class="fa-solid fa-city input-icon"></i>

                                    <input type="text" name="township"
                                        value="{{ old('township', Auth::user()->township ?? '') }}" readonly
                                        class="form-control profile-input @error('township') is-invalid @enderror"
                                        placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                </div>

                                @error('township')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>



                            {{-- ================================================= --}}
                            {{-- State / Region --}}
                            {{-- ================================================= --}}

                            <div class="col-md-6 mb-4">

                                <label class="profile-input-label">
                                    <i class="fa-solid fa-map"></i>
                                    တိုင်းဒေသကြီး / ပြည်နယ်
                                </label>

                                <div class="profile-input-wrapper">

                                    <i class="fa-solid fa-map input-icon"></i>

                                    <input type="text" name="state_region"
                                        value="{{ old('state_region', Auth::user()->state_region ?? '') }}" readonly
                                        class="form-control profile-input @error('state_region') is-invalid @enderror"
                                        placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                </div>

                                @error('state_region')
                                    <div class="invalid-feedback d-block">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>



                            {{-- ================================================= --}}
                            {{-- Latitude --}}
                            {{-- ================================================= --}}

                            <div class="col-md-6 mb-4">

                                <label class="profile-input-label">
                                    <i class="fa-solid fa-location-crosshairs"></i>
                                    Latitude
                                </label>

                                <div class="profile-input-wrapper location-input">

                                    <i class="fa-solid fa-location-crosshairs input-icon"></i>

                                    <input type="text" name="latitude" id="latitude"
                                        value="{{ old('latitude', Auth::user()->latitude ?? '') }}" readonly
                                        class="form-control profile-input"
                                        placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                    <span class="auto-badge">
                                        အလိုအလျောက်
                                    </span>

                                </div>

                            </div>



                            {{-- ================================================= --}}
                            {{-- Longitude --}}
                            {{-- ================================================= --}}

                            <div class="col-md-6 mb-4">

                                <label class="profile-input-label">
                                    <i class="fa-solid fa-location-crosshairs"></i>
                                    Longitude
                                </label>

                                <div class="profile-input-wrapper location-input">

                                    <i class="fa-solid fa-location-crosshairs input-icon"></i>

                                    <input type="text" name="longitude" id="longitude"
                                        value="{{ old('longitude', Auth::user()->longitude ?? '') }}" readonly
                                        class="form-control profile-input"
                                        placeholder="မြေပုံမှ အလိုအလျောက် ဖြည့်ပေးပါမည်">

                                    <span class="auto-badge">
                                        အလိုအလျောက်
                                    </span>

                                </div>

                            </div>

                            <div class="profile-create-wrapper">
                                <button class="profile-create-btn" type="submit">
                                    <span class="btn-icon">
                                        <i class="fa-solid fa-user-plus"></i>
                                    </span>

                                    <span class="btn-text">
                                        ပရိုဖိုင် ဖန်တီးရန်
                                    </span>

                                    <span class="btn-arrow">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </span>
                                </button>
                            </div>



                            {{-- ================================================= --}}
                            {{-- Map --}}
                            {{-- ================================================= --}}

                            <div class="col-md-12 mt-2">

                                <div class="map-section">

                                    <div class="map-header">

                                        <div class="map-title">

                                            <div class="map-icon">
                                                <i class="fa-solid fa-map-location-dot"></i>
                                            </div>

                                            <div>

                                                <h5>
                                                    တည်နေရာရွေးချယ်ရန်
                                                </h5>

                                                <p>
                                                    မြေပုံပေါ်တွင် သက်ဆိုင်ရာနေရာကို နှိပ်ပါ။
                                                </p>

                                            </div>

                                        </div>

                                        <div class="map-status" id="mapStatus">

                                            <i class="fa-solid fa-circle-info"></i>

                                            တည်နေရာ မရွေးချယ်ရသေးပါ

                                        </div>

                                    </div>


                                    <div class="map-wrapper">

                                        <div id="map"></div>

                                        <div class="map-overlay-hint">

                                            <i class="fa-solid fa-hand-pointer"></i>

                                            မြေပုံပေါ်တွင် နှိပ်ပြီး တည်နေရာရွေးချယ်ပါ

                                        </div>

                                    </div>


                                    <div class="map-footer">

                                        <div>
                                            <i class="fa-solid fa-circle-check"></i>
                                            တည်နေရာရွေးချယ်ပြီးပါက အချက်အလက်များကို အလိုအလျောက် ဖြည့်ပေးပါမည်။
                                        </div>

                                        <div>
                                            <i class="fa-solid fa-language"></i>
                                            တည်နေရာအချက်အလက်များကို မြန်မာဘာသာဖြင့် ပြသပေးပါမည်။
                                        </div>

                                    </div>

                                </div>

                            </div>


                        </div>
                    </form>

                </div>

            </div>

        </div>
    </div>
@endsection

@section('MapJS')
    {{-- <script>
        // ============================================================
        // Default Location - Mandalay
        // ============================================================

        const defaultLatitude = 21.9588;
        const defaultLongitude = 96.0891;


        // ============================================================
        // Old Latitude / Longitude
        // ============================================================

        const oldLatitude = "{{ old('latitude', $admin->latitude ?? '') }}";
        const oldLongitude = "{{ old('longitude', $admin->longitude ?? '') }}";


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
        // OpenStreetMap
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
        // Existing Location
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

            updateMapStatus(true);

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
            // Create Marker
            // --------------------------------------------------------

            marker = L.marker([
                lat,
                lng
            ]).addTo(map);


            // --------------------------------------------------------
            // Latitude
            // --------------------------------------------------------

            document.getElementById('latitude').value =
                lat.toFixed(7);


            // --------------------------------------------------------
            // Longitude
            // --------------------------------------------------------

            document.getElementById('longitude').value =
                lng.toFixed(7);


            // --------------------------------------------------------
            // Loading Status
            // --------------------------------------------------------

            updateMapStatus('loading');


            // --------------------------------------------------------
            // Reverse Geocoding
            // --------------------------------------------------------

            getAddress(lat, lng);

        });


        // ============================================================
        // Map Status
        // ============================================================

        function updateMapStatus(status) {

            const statusElement =
                document.getElementById('mapStatus');


            if (status === 'loading') {

                statusElement.classList.remove('active');

                statusElement.innerHTML = `
                <i class="fa-solid fa-spinner fa-spin"></i>
                တည်နေရာအချက်အလက် ရှာဖွေနေသည်...
            `;

                return;
            }


            if (status === true) {

                statusElement.classList.add('active');

                statusElement.innerHTML = `
                <i class="fa-solid fa-circle-check"></i>
                တည်နေရာ ရွေးချယ်ပြီးပါပြီ
            `;

                return;
            }


            statusElement.classList.remove('active');

            statusElement.innerHTML = `
            <i class="fa-solid fa-circle-info"></i>
            တည်နေရာ မရွေးချယ်ရသေးပါ
        `;

        }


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
                    // Popup
                    // ====================================================

                    marker
                        .bindPopup(`
                    <div style="min-width:220px;">

                        <div style="
                            font-weight:700;
                            font-size:14px;
                            margin-bottom:8px;
                        ">
                            <i class="fa-solid fa-location-dot"></i>
                            ရွေးချယ်ထားသော တည်နေရာ
                        </div>

                        <hr class="my-2">

                        <div style="margin-bottom:5px;">
                            <strong>လိပ်စာ:</strong><br>
                            ${displayAddress || '-'}
                        </div>

                        <div style="margin-bottom:5px;">
                            <strong>မြို့နယ်:</strong>
                            ${township || '-'}
                        </div>

                        <div style="margin-bottom:5px;">
                            <strong>တိုင်း / ပြည်နယ်:</strong>
                            ${stateRegion || '-'}
                        </div>

                        <div style="margin-bottom:5px;">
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


                    // ====================================================
                    // Success
                    // ====================================================

                    updateMapStatus(true);


                    // ====================================================
                    // Small Animation
                    // ====================================================

                    const fields = [
                        '[name="address"]',
                        '[name="township"]',
                        '[name="state_region"]',
                        '[name="latitude"]',
                        '[name="longitude"]'
                    ];


                    fields.forEach(selector => {

                        const element =
                            document.querySelector(selector);

                        if (!element) return;


                        element.classList.remove(
                            'location-filled-animation'
                        );


                        void element.offsetWidth;


                        element.classList.add(
                            'location-filled-animation'
                        );

                    });

                })


                .catch(error => {

                    console.error(
                        'Location error:',
                        error
                    );


                    updateMapStatus(false);

                });

        }


        // ============================================================
        // Profile Image Preview
        // ============================================================

        document
            .getElementById('profile_image')
            ?.addEventListener('change', function(e) {

                const file = e.target.files[0];

                if (!file) return;


                const reader = new FileReader();


                reader.onload = function(event) {

                    const preview =
                        document.getElementById(
                            'profilePreview'
                        );

                    const placeholder =
                        document.getElementById(
                            'profilePlaceholder'
                        );


                    preview.src =
                        event.target.result;

                    preview.style.display =
                        'block';


                    if (placeholder) {

                        placeholder.style.display =
                            'none';

                    }

                };


                reader.readAsDataURL(file);

            });
    </script> --}}

    {{-- <script>
        // ============================================================
        // Default Location - Mandalay
        // ============================================================

        const defaultLatitude = 21.9588;
        const defaultLongitude = 96.0891;


        // ============================================================
        // Saved Latitude / Longitude
        // ============================================================

        const savedLatitude =
            "{{ old('latitude', $admin->latitude ?? '') }}";

        const savedLongitude =
            "{{ old('longitude', $admin->longitude ?? '') }}";


        // ============================================================
        // Convert Coordinates
        // ============================================================

        const latitude = savedLatitude !== '' ?
            parseFloat(savedLatitude) :
            defaultLatitude;

        const longitude = savedLongitude !== '' ?
            parseFloat(savedLongitude) :
            defaultLongitude;


        // ============================================================
        // Create Map
        // ============================================================

        const map = L.map('map').setView(
            [latitude, longitude],
            savedLatitude !== '' && savedLongitude !== '' ?
            17 :
            13
        );


        // ============================================================
        // OpenStreetMap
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
        // Large Blue Marker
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
        // Existing Saved Location
        // ============================================================

        if (
            savedLatitude !== '' &&
            savedLongitude !== '' &&
            !isNaN(latitude) &&
            !isNaN(longitude)
        ) {

            marker = L.marker(
                [
                    latitude,
                    longitude
                ], {
                    icon: blueLocationIcon
                }
            ).addTo(map);


            // --------------------------------------------------------
            // Existing Location Popup
            // --------------------------------------------------------

            marker.bindPopup(`
            <div style="
                min-width:220px;
                text-align:center;
            ">

                <div style="
                    font-weight:700;
                    font-size:14px;
                    margin-bottom:8px;
                ">

                    <i
                        class="fa-solid fa-location-dot"
                        style="color:#2563eb;"
                    ></i>

                    လက်ရှိသိမ်းထားသော တည်နေရာ

                </div>

                <hr class="my-2">

                <div style="
                    font-size:12px;
                    color:#555;
                ">

                    တည်နေရာကို မြေပုံပေါ်တွင်
                    ပြန်လည်ပြသထားပါသည်။

                </div>

            </div>
        `);


            // --------------------------------------------------------
            // Status
            // --------------------------------------------------------

            updateMapStatus(true);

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
            // Create New Blue Marker
            // --------------------------------------------------------

            marker = L.marker(
                [
                    lat,
                    lng
                ], {
                    icon: blueLocationIcon
                }
            ).addTo(map);


            // --------------------------------------------------------
            // Latitude
            // --------------------------------------------------------

            document.getElementById('latitude').value =
                lat.toFixed(7);


            // --------------------------------------------------------
            // Longitude
            // --------------------------------------------------------

            document.getElementById('longitude').value =
                lng.toFixed(7);


            // --------------------------------------------------------
            // Loading
            // --------------------------------------------------------

            updateMapStatus('loading');


            // --------------------------------------------------------
            // Reverse Geocoding
            // --------------------------------------------------------

            getAddress(lat, lng);

        });


        // ============================================================
        // Map Status
        // ============================================================

        function updateMapStatus(status) {

            const statusElement =
                document.getElementById('mapStatus');


            if (!statusElement) return;


            if (status === 'loading') {

                statusElement.classList.remove('active');

                statusElement.innerHTML = `
                <i class="fa-solid fa-spinner fa-spin"></i>
                တည်နေရာအချက်အလက် ရှာဖွေနေသည်...
            `;

                return;
            }


            if (status === true) {

                statusElement.classList.add('active');

                statusElement.innerHTML = `
                <i class="fa-solid fa-circle-check"></i>
                တည်နေရာ ရွေးချယ်ပြီးပါပြီ
            `;

                return;
            }


            statusElement.classList.remove('active');

            statusElement.innerHTML = `
            <i class="fa-solid fa-circle-info"></i>
            တည်နေရာ မရွေးချယ်ရသေးပါ
        `;

        }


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


                    const addressInput =
                        document.querySelector(
                            '[name="address"]'
                        );


                    if (addressInput) {

                        addressInput.value =
                            displayAddress;

                    }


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


                    const townshipInput =
                        document.querySelector(
                            '[name="township"]'
                        );


                    if (townshipInput) {

                        townshipInput.value =
                            township;

                    }


                    // ====================================================
                    // State / Region
                    // ============================================================

                    const stateRegion =
                        address.state ||
                        address.region ||
                        address.province ||
                        '';


                    const stateInput =
                        document.querySelector(
                            '[name="state_region"]'
                        );


                    if (stateInput) {

                        stateInput.value =
                            stateRegion;

                    }


                    // ====================================================
                    // Popup
                    // ============================================================

                    marker
                        .bindPopup(`
                    <div style="
                        min-width:220px;
                    ">

                        <div style="
                            font-weight:700;
                            font-size:14px;
                            margin-bottom:8px;
                        ">

                            <i
                                class="fa-solid
                                fa-location-dot"
                                style="color:#2563eb;"
                            ></i>

                            ရွေးချယ်ထားသော တည်နေရာ

                        </div>

                        <hr class="my-2">

                        <div style="
                            margin-bottom:5px;
                        ">

                            <strong>လိပ်စာ:</strong><br>

                            ${displayAddress || '-'}

                        </div>

                        <div style="
                            margin-bottom:5px;
                        ">

                            <strong>မြို့နယ်:</strong>

                            ${township || '-'}

                        </div>

                        <div>

                            <strong>
                                တိုင်း / ပြည်နယ်:
                            </strong>

                            ${stateRegion || '-'}

                        </div>

                    </div>
                `)
                        .openPopup();


                    // ====================================================
                    // Success
                    // ====================================================

                    updateMapStatus(true);

                })

                .catch(error => {

                    console.error(
                        'Location error:',
                        error
                    );

                    updateMapStatus(false);

                });

        }


        // ============================================================
        // Profile Image Preview
        // ============================================================

        document
            .getElementById('profile_image')
            ?.addEventListener(
                'change',
                function(e) {

                    const file =
                        e.target.files[0];

                    if (!file) return;


                    const reader =
                        new FileReader();


                    reader.onload =
                        function(event) {

                            const preview =
                                document.getElementById(
                                    'profilePreview'
                                );


                            const placeholder =
                                document.getElementById(
                                    'profilePlaceholder'
                                );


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

                }
            );
    </script> --}}

    <script>
        // ============================================================
        // Default Location - Mandalay
        // ============================================================

        const defaultLatitude = 21.9588;
        const defaultLongitude = 96.0891;


        // ============================================================
        // Saved Latitude / Longitude From Database
        // ============================================================

        const savedLatitude =
            "{{ old('latitude', $admin->latitude ?? '') }}";

        const savedLongitude =
            "{{ old('longitude', $admin->longitude ?? '') }}";


        // ============================================================
        // Check Saved Location
        // ============================================================

        const hasSavedLocation =
            savedLatitude !== '' &&
            savedLongitude !== '' &&
            !isNaN(parseFloat(savedLatitude)) &&
            !isNaN(parseFloat(savedLongitude));


        // ============================================================
        // Final Coordinates
        // ============================================================

        const latitude = hasSavedLocation ?
            parseFloat(savedLatitude) :
            defaultLatitude;

        const longitude = hasSavedLocation ?
            parseFloat(savedLongitude) :
            defaultLongitude;


        // ============================================================
        // Create Map
        // ============================================================

        const map = L.map('map').setView(
            [latitude, longitude],
            hasSavedLocation ? 17 : 13
        );


        // ============================================================
        // OpenStreetMap
        // ============================================================

        L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,

                attribution: '&copy; OpenStreetMap contributors'
            }
        ).addTo(map);


        // ============================================================
        // Marker Variable
        // ============================================================

        let marker = null;


        // ============================================================
        // Large Blue Location Icon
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
        // Saved Location From Database
        // ============================================================

        if (hasSavedLocation) {

            console.log("Saved Latitude:", latitude);
            console.log("Saved Longitude:", longitude);


            marker = L.marker(
                [
                    latitude,
                    longitude
                ], {
                    icon: blueLocationIcon,

                    // Marker ကို အပေါ်ဆုံးမှာထားရန်
                    zIndexOffset: 1000
                }
            ).addTo(map);


            // ========================================================
            // Popup
            // ========================================================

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


            // ========================================================
            // Status
            // ========================================================

            updateMapStatus(true);

        }


        // ============================================================
        // Map Click
        // ============================================================

        map.on('click', function(e) {

            const lat = e.latlng.lat;

            const lng = e.latlng.lng;


            // --------------------------------------------------------
            // Remove Existing Marker
            // --------------------------------------------------------

            if (marker) {

                map.removeLayer(marker);

            }


            // --------------------------------------------------------
            // Create New Marker
            // --------------------------------------------------------

            marker = L.marker(
                [
                    lat,
                    lng
                ], {
                    icon: blueLocationIcon
                }
            ).addTo(map);


            // --------------------------------------------------------
            // Update Latitude
            // --------------------------------------------------------

            const latitudeInput =
                document.getElementById('latitude');

            if (latitudeInput) {

                latitudeInput.value =
                    lat.toFixed(7);

            }


            // --------------------------------------------------------
            // Update Longitude
            // --------------------------------------------------------

            const longitudeInput =
                document.getElementById('longitude');

            if (longitudeInput) {

                longitudeInput.value =
                    lng.toFixed(7);

            }


            // --------------------------------------------------------
            // Loading Status
            // --------------------------------------------------------

            updateMapStatus('loading');


            // --------------------------------------------------------
            // Reverse Geocoding
            // --------------------------------------------------------

            getAddress(lat, lng);

        });


        // ============================================================
        // Map Status
        // ============================================================

        function updateMapStatus(status) {

            const statusElement =
                document.getElementById('mapStatus');


            if (!statusElement) return;


            if (status === 'loading') {

                statusElement.classList.remove('active');

                statusElement.innerHTML = `
                <i class="fa-solid fa-spinner fa-spin"></i>

                တည်နေရာအချက်အလက်
                ရှာဖွေနေသည်...
            `;

                return;
            }


            if (status === true) {

                statusElement.classList.add('active');

                statusElement.innerHTML = `
                <i class="fa-solid fa-circle-check"></i>

                တည်နေရာ ရွေးချယ်ပြီးပါပြီ
            `;

                return;
            }


            statusElement.classList.remove('active');

            statusElement.innerHTML = `
            <i class="fa-solid fa-circle-info"></i>

            တည်နေရာ မရွေးချယ်ရသေးပါ
        `;

        }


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

                    console.log(
                        'Nominatim:',
                        data
                    );


                    const address =
                        data.address || {};


                    // ====================================================
                    // Full Address
                    // ====================================================

                    const displayAddress =
                        data.display_name || '';


                    const addressInput =
                        document.querySelector(
                            '[name="address"]'
                        );


                    if (addressInput) {

                        addressInput.value =
                            displayAddress;

                    }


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


                    const townshipInput =
                        document.querySelector(
                            '[name="township"]'
                        );


                    if (townshipInput) {

                        townshipInput.value =
                            township;

                    }


                    // ====================================================
                    // State / Region
                    // ====================================================

                    const stateRegion =
                        address.state ||
                        address.region ||
                        address.province ||
                        '';


                    const stateInput =
                        document.querySelector(
                            '[name="state_region"]'
                        );


                    if (stateInput) {

                        stateInput.value =
                            stateRegion;

                    }


                    // ====================================================
                    // Popup
                    // ====================================================

                    if (marker) {

                        marker.bindPopup(`

                    <div style="
                        min-width:240px;
                    ">

                        <div style="
                            font-weight:700;
                            font-size:15px;
                            color:#2563eb;
                            margin-bottom:8px;
                        ">

                            <i class="fa-solid fa-location-dot"></i>

                            ရွေးချယ်ထားသော တည်နေရာ

                        </div>

                        <hr>

                        <div style="
                            font-size:13px;
                            line-height:1.7;
                        ">

                            <div>
                                <strong>လိပ်စာ:</strong><br>
                                ${displayAddress || '-'}
                            </div>

                            <div>
                                <strong>မြို့နယ်:</strong>
                                ${township || '-'}
                            </div>

                            <div>
                                <strong>
                                    တိုင်း / ပြည်နယ်:
                                </strong>

                                ${stateRegion || '-'}
                            </div>

                        </div>

                    </div>

                `).openPopup();

                    }


                    // ====================================================
                    // Success
                    // ====================================================

                    updateMapStatus(true);

                })

                .catch(error => {

                    console.error(
                        'Location error:',
                        error
                    );

                    updateMapStatus(false);

                });

        }


        // ============================================================
        // Profile Image Preview
        // ============================================================

        document
            .getElementById('profile_image')
            ?.addEventListener(
                'change',
                function(e) {

                    const file =
                        e.target.files[0];

                    if (!file) return;


                    const reader =
                        new FileReader();


                    reader.onload =
                        function(event) {

                            const preview =
                                document.getElementById(
                                    'profilePreview'
                                );


                            const placeholder =
                                document.getElementById(
                                    'profilePlaceholder'
                                );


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

                }
            );
    </script>

    {{-- <script>
        // ============================================================
        // Default Location - Mandalay
        // ============================================================

        const defaultLatitude = 21.9588;
        const defaultLongitude = 96.0891;


        // ============================================================
        // Old Latitude / Longitude
        // ============================================================

        const oldLatitude = "{{ old('latitude', Auth::user()->latitude ?? '') }}";
        const oldLongitude = "{{ old('longitude', Auth::user()->longitude ?? '') }}";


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
            17
        );


        // ============================================================
        // Normal Map - OpenStreetMap
        // ============================================================

        const normalMap = L.tileLayer(
            'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,

                attribution: '&copy; OpenStreetMap contributors'
            }
        );


        // ============================================================
        // Satellite Map - Esri World Imagery
        // ============================================================

        const satelliteMap = L.tileLayer(
            'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 20,

                attribution: 'Tiles &copy; Esri'
            }
        );


        // ============================================================
        // Default = Satellite
        // ============================================================

        satelliteMap.addTo(map);


        // ============================================================
        // Map Type Control
        // ============================================================

        const baseMaps = {

            "🛰️ ဂြိုဟ်တုမြေပုံ": satelliteMap,

            "🗺️ ပုံမှန်မြေပုံ": normalMap

        };


        L.control.layers(
            baseMaps,
            null, {
                position: 'topright'
            }
        ).addTo(map);


        // ============================================================
        // Marker
        // ============================================================

        let marker = null;


        // ============================================================
        // Existing Location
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
                ])
                .addTo(map);


            updateMapStatus(true);


            // --------------------------------------------------------
            // Existing Location Popup
            // --------------------------------------------------------

            marker.bindPopup(`
            <div style="min-width:220px;">

                <div style="
                    font-weight:700;
                    font-size:14px;
                    margin-bottom:8px;
                ">
                    <i class="fa-solid fa-location-dot"></i>
                    လက်ရှိသိမ်းထားသော တည်နေရာ
                </div>

                <hr class="my-2">

                <div style="margin-bottom:5px;">
                    <strong>Latitude:</strong>
                    ${latitude.toFixed(7)}
                </div>

                <div>
                    <strong>Longitude:</strong>
                    ${longitude.toFixed(7)}
                </div>

            </div>
        `);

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
            // Latitude
            // --------------------------------------------------------

            document.getElementById('latitude').value =
                lat.toFixed(7);


            // --------------------------------------------------------
            // Longitude
            // --------------------------------------------------------

            document.getElementById('longitude').value =
                lng.toFixed(7);


            // --------------------------------------------------------
            // Loading Status
            // --------------------------------------------------------

            updateMapStatus('loading');


            // --------------------------------------------------------
            // Reverse Geocoding
            // --------------------------------------------------------

            getAddress(lat, lng);

        });


        // ============================================================
        // Map Status
        // ============================================================

        function updateMapStatus(status) {

            const statusElement =
                document.getElementById('mapStatus');


            if (!statusElement) return;


            // --------------------------------------------------------
            // Loading
            // --------------------------------------------------------

            if (status === 'loading') {

                statusElement.classList.remove('active');

                statusElement.innerHTML = `
                <i class="fa-solid fa-spinner fa-spin"></i>
                တည်နေရာအချက်အလက် ရှာဖွေနေသည်...
            `;

                return;
            }


            // --------------------------------------------------------
            // Success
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
            // Default
            // --------------------------------------------------------

            statusElement.classList.remove('active');

            statusElement.innerHTML = `
            <i class="fa-solid fa-circle-info"></i>
            တည်နေရာ မရွေးချယ်ရသေးပါ
        `;

        }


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
                    // Popup
                    // ====================================================

                    marker
                        .bindPopup(`
                    <div style="min-width:220px;">

                        <div style="
                            font-weight:700;
                            font-size:14px;
                            margin-bottom:8px;
                        ">
                            <i class="fa-solid fa-location-dot"></i>
                            ရွေးချယ်ထားသော တည်နေရာ
                        </div>

                        <hr class="my-2">

                        <div style="margin-bottom:5px;">
                            <strong>လိပ်စာ:</strong><br>
                            ${displayAddress || '-'}
                        </div>

                        <div style="margin-bottom:5px;">
                            <strong>မြို့နယ်:</strong>
                            ${township || '-'}
                        </div>

                        <div style="margin-bottom:5px;">
                            <strong>တိုင်း / ပြည်နယ်:</strong>
                            ${stateRegion || '-'}
                        </div>

                        <div style="margin-bottom:5px;">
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


                    // ====================================================
                    // Success
                    // ====================================================

                    updateMapStatus(true);


                    // ====================================================
                    // Animation
                    // ====================================================

                    const fields = [

                        '[name="address"]',

                        '[name="township"]',

                        '[name="state_region"]',

                        '[name="latitude"]',

                        '[name="longitude"]'

                    ];


                    fields.forEach(selector => {

                        const element =
                            document.querySelector(selector);


                        if (!element) return;


                        element.classList.remove(
                            'location-filled-animation'
                        );


                        void element.offsetWidth;


                        element.classList.add(
                            'location-filled-animation'
                        );

                    });

                })


                .catch(error => {

                    console.error(
                        'Location error:',
                        error
                    );


                    updateMapStatus(false);

                });

        }


        // ============================================================
        // Profile Image Preview
        // ============================================================

        document
            .getElementById('profile_image')
            ?.addEventListener('change', function(e) {

                const file = e.target.files[0];

                if (!file) return;


                const reader = new FileReader();


                reader.onload = function(event) {

                    const preview =
                        document.getElementById(
                            'profilePreview'
                        );


                    const placeholder =
                        document.getElementById(
                            'profilePlaceholder'
                        );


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
    </script> --}}
@endsection
