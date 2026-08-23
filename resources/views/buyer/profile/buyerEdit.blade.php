@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ကုမ္ပဏီအချက်အလက်ပြင်ဆင်ရန် </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('BuyerProfile#buyerDetail') }}"
                            class=" text-decoration-none">ကုမ္ပဏီအချက်အလက် အသေးစိတ်ကြည့်ရန်</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ကုမ္ပဏီအချက်အလက်ပြင်ဆင်ရန်</li>
                </ol>
            </nav>
        </div>
        <hr>




        <div class="buyer-edit-page">

            <div class="container buyer-form-wrapper">

                <div class="buyer-form-card">

                    {{-- =====================================================
                 HEADER
            ====================================================== --}}

                    <div class="buyer-form-header">

                        <div class="buyer-header-content">

                            <div class="buyer-header-icon">

                                <i class="fa-solid fa-building-circle-check"></i>

                            </div>


                            <div>

                                <h2 class="buyer-header-title">
                                    ကုမ္ပဏီအချက်အလက်ပြင်ဆင်ရန်
                                </h2>

                                <p class="buyer-header-subtitle">
                                    ကုမ္ပဏီအချက်အလက်များနှင့် တည်နေရာကို ပြင်ဆင်နိုင်ပါသည်
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                 BODY
            ====================================================== --}}

                    <div class="buyer-form-body">

                        <form action="{{ route('BuyerProfile#buyerUpdate') }}" method="POST" id="buyerProfileForm">

                            @csrf

                            {{-- =================================================
                         COMPANY INFORMATION
                    ================================================== --}}

                            <div class="form-section-title">

                                <i class="fa-solid fa-building"></i>

                                ကုမ္ပဏီအချက်အလက်

                            </div>


                            <div class="row">


                                {{-- BUSINESS NAME --}}

                                <div class="col-lg-6">

                                    <div class="buyer-input-group">

                                        <label for="business_name" class="buyer-input-label">

                                            <i class="fa-solid fa-building"></i>

                                            ကုမ္ပဏီအမည်

                                        </label>


                                        <input type="text" name="business_name" id="business_name" class="buyer-input"
                                            value="{{ old('business_name', $buyerDetail->business_name ?? '') }}"
                                            placeholder="ကုမ္ပဏီအမည် ထည့်သွင်းပါ" required>

                                    </div>

                                </div>


                                {{-- LICENSE --}}

                                <div class="col-lg-6">

                                    <div class="buyer-input-group">

                                        <label for="license_no" class="buyer-input-label">

                                            <i class="fa-solid fa-id-card"></i>

                                            လိုင်စင်အမှတ်

                                        </label>


                                        <input type="text" name="license_no" id="license_no" class="buyer-input"
                                            value="{{ old('license_no', $buyerDetail->license_no ?? '') }}"
                                            placeholder="လိုင်စင်အမှတ် ထည့်သွင်းပါ" required>

                                    </div>

                                </div>


                                {{-- PHONE --}}

                                <div class="col-lg-6">

                                    <div class="buyer-input-group">

                                        <label for="phone" class="buyer-input-label">

                                            <i class="fa-solid fa-phone"></i>

                                            ဖုန်းနံပါတ်

                                        </label>


                                        <input type="text" name="phone" id="phone" class="buyer-input"
                                            value="{{ old('phone', $buyerDetail->phone ?? '') }}"
                                            placeholder="ဖုန်းနံပါတ် ထည့်သွင်းပါ" required>

                                    </div>

                                </div>


                                {{-- ADDRESS --}}

                                <div class="col-lg-6">

                                    <div class="buyer-input-group">

                                        <label for="address" class="buyer-input-label">

                                            <i class="fa-solid fa-location-dot"></i>

                                            လိပ်စာ

                                        </label>

                                        <textarea name="address" id="address" class="buyer-input" cols="30" rows="4"
                                            placeholder="လိပ်စာ ထည့်သွင်းပါ" required readonly>{{ old('address', $buyerDetail->address ?? '') }}</textarea>

                                    </div>

                                </div>


                                {{-- TOWNSHIP --}}

                                <div class="col-lg-6">

                                    <div class="buyer-input-group">

                                        <label for="township" class="buyer-input-label">

                                            <i class="fa-solid fa-map-location-dot"></i>

                                            မြို့နယ်

                                        </label>


                                        <input type="text" name="township" id="township" class="buyer-input"
                                            value="{{ old('township', $buyerDetail->township ?? '') }}"
                                            placeholder="မြို့နယ်" required readonly>



                                    </div>

                                </div>


                                {{-- STATE REGION --}}

                                <div class="col-lg-6">

                                    <div class="buyer-input-group">

                                        <label for="state_region" class="buyer-input-label">

                                            <i class="fa-solid fa-map"></i>

                                            တိုင်းဒေသကြီး / ပြည်နယ်

                                        </label>


                                        <input type="text" name="state_region" id="state_region" class="buyer-input"
                                            value="{{ old('state_region', $buyerDetail->state_region ?? '') }}"
                                            placeholder="တိုင်းဒေသကြီး / ပြည်နယ်" required readonly>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                         LOCATION INFORMATION
                    ================================================== --}}

                            <div class="form-section-title mt-4">

                                <i class="fa-solid fa-location-crosshairs"></i>

                                တည်နေရာအချက်အလက်

                            </div>


                            <div class="row">


                                {{-- LATITUDE --}}

                                <div class="col-lg-6">

                                    <div class="buyer-input-group">

                                        <label for="latitude" class="buyer-input-label">

                                            <i class="fa-solid fa-arrows-up-down-left-right"></i>

                                            Latitude

                                        </label>


                                        <input type="text" name="latitude" id="latitude"
                                            class="buyer-input buyer-location-input"
                                            value="{{ old('latitude', $buyerDetail->latitude ?? '') }}"
                                            placeholder="မြေပုံပေါ်တွင် နေရာရွေးပါ" readonly>


                                    </div>

                                </div>


                                {{-- LONGITUDE --}}

                                <div class="col-lg-6">

                                    <div class="buyer-input-group">

                                        <label for="longitude" class="buyer-input-label">

                                            <i class="fa-solid fa-arrows-left-right"></i>

                                            Longitude

                                        </label>


                                        <input type="text" name="longitude" id="longitude"
                                            class="buyer-input buyer-location-input"
                                            value="{{ old('longitude', $buyerDetail->longitude ?? '') }}"
                                            placeholder="မြေပုံပေါ်တွင် နေရာရွေးပါ" readonly>


                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                         MAP
                    ================================================== --}}

                            <div class="buyer-map-section">

                                <div class="buyer-map-heading">

                                    <div class="buyer-map-heading-left">

                                        <div class="buyer-map-heading-icon">

                                            <i class="fa-solid fa-map-location-dot"></i>

                                        </div>


                                        <div>

                                            <h5>
                                                ကုမ္ပဏီတည်နေရာရွေးချယ်ရန်
                                            </h5>

                                            <p>
                                                မြေပုံပေါ်တွင် ကုမ္ပဏီတည်နေရာကို နှိပ်ရွေးချယ်ပါ
                                            </p>

                                        </div>

                                    </div>


                                    <div class="map-click-badge">

                                        <i class="fa-solid fa-hand-pointer"></i>

                                        မြေပုံကို နှိပ်ပါ

                                    </div>

                                </div>


                                <div id="buyerLocationMap"></div>


                                <div class="location-note">

                                    <i class="fa-solid fa-circle-info"></i>

                                    မြေပုံပေါ်တွင် နေရာတစ်ခုကို နှိပ်လိုက်ပါက
                                    Latitude၊ Longitude၊ လိပ်စာ၊ မြို့နယ်နှင့်
                                    တိုင်းဒေသကြီး / ပြည်နယ်တို့ကို အလိုအလျောက် ဖြည့်ပေးပါမည်။

                                </div>

                            </div>


                            {{-- =================================================
                         SUBMIT BUTTON
                    ================================================== --}}

                            <div class="buyer-submit-wrapper">

                                <button type="submit" class="buyer-submit-btn">

                                    <i class="fa-solid fa-floppy-disk"></i>

                                    အချက်အလက်များ သိမ်းဆည်းရန်

                                </button>

                            </div>


                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@section('MapJS')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ============================================================
            // Default Location - Mandalay
            // ============================================================

            const defaultLatitude = 21.9588;
            const defaultLongitude = 96.0891;


            // ============================================================
            // Saved Location From Database
            // ============================================================

            const savedLatitude =
                @json(old('latitude', $buyerDetail->latitude ?? null));


            const savedLongitude =
                @json(old('longitude', $buyerDetail->longitude ?? null));


            // ============================================================
            // Check Saved Location
            // ============================================================

            const hasSavedLocation =
                savedLatitude !== null &&
                savedLatitude !== '' &&
                savedLongitude !== null &&
                savedLongitude !== '' &&
                !isNaN(parseFloat(savedLatitude)) &&
                !isNaN(parseFloat(savedLongitude));


            // ============================================================
            // Initial Location
            // ============================================================

            let initialLatitude =
                hasSavedLocation ?
                parseFloat(savedLatitude) :
                defaultLatitude;


            let initialLongitude =
                hasSavedLocation ?
                parseFloat(savedLongitude) :
                defaultLongitude;


            // ============================================================
            // Create Map
            // ============================================================

            const buyerMap =
                L.map('buyerLocationMap', {

                    zoomControl: true,

                    attributionControl: true,

                    dragging: true,

                    scrollWheelZoom: true,

                    doubleClickZoom: true,

                    touchZoom: true

                });


            // ============================================================
            // OpenStreetMap
            // ============================================================

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

                    maxZoom: 19,

                    attribution: '&copy; OpenStreetMap contributors'

                }
            ).addTo(buyerMap);


            // ============================================================
            // Set Initial View
            // ============================================================

            buyerMap.setView(
                [
                    initialLatitude,
                    initialLongitude
                ],
                hasSavedLocation ? 17 : 13
            );


            // ============================================================
            // Custom Marker
            // ============================================================

            const buyerLocationIcon =
                L.divIcon({

                    className: 'buyer-map-marker',

                    html: `

                    <div class="buyer-marker-wrapper">

                        <div class="buyer-marker">

                            <i class="
                                fa-solid
                                fa-location-dot
                            "></i>

                        </div>

                    </div>

                `,

                    iconSize: [
                        60,
                        60
                    ],

                    iconAnchor: [
                        30,
                        53
                    ],

                    popupAnchor: [
                        0,
                        -50
                    ]

                });


            // ============================================================
            // Create Marker
            // ============================================================

            let buyerMarker =
                L.marker(
                    [
                        initialLatitude,
                        initialLongitude
                    ], {

                        icon: buyerLocationIcon,

                        draggable: true,

                        zIndexOffset: 1000

                    }
                ).addTo(buyerMap);


            // ============================================================
            // Existing Location
            // ============================================================

            if (hasSavedLocation) {

                updateCoordinates(
                    initialLatitude,
                    initialLongitude
                );

            }


            // ============================================================
            // Map Click
            // ============================================================

            buyerMap.on(
                'click',
                function(e) {

                    const latitude =
                        e.latlng.lat;


                    const longitude =
                        e.latlng.lng;


                    // Move Marker

                    buyerMarker.setLatLng(
                        [
                            latitude,
                            longitude
                        ]
                    );


                    // Update Coordinates

                    updateCoordinates(
                        latitude,
                        longitude
                    );


                    // Reverse Geocoding

                    reverseGeocode(
                        latitude,
                        longitude
                    );

                }
            );


            // ============================================================
            // Marker Drag
            // ============================================================

            buyerMarker.on(
                'dragend',
                function(e) {

                    const position =
                        e.target.getLatLng();


                    const latitude =
                        position.lat;


                    const longitude =
                        position.lng;


                    updateCoordinates(
                        latitude,
                        longitude
                    );


                    reverseGeocode(
                        latitude,
                        longitude
                    );

                }
            );


            // ============================================================
            // Update Latitude / Longitude
            // ============================================================

            function updateCoordinates(
                latitude,
                longitude
            ) {

                document.getElementById(
                        'latitude'
                    ).value =
                    latitude.toFixed(7);


                document.getElementById(
                        'longitude'
                    ).value =
                    longitude.toFixed(7);

            }


            // ============================================================
            // Reverse Geocoding
            // OpenStreetMap Nominatim
            // ============================================================

            function reverseGeocode(
                latitude,
                longitude
            ) {

                const addressInput =
                    document.getElementById(
                        'address'
                    );


                const townshipInput =
                    document.getElementById(
                        'township'
                    );


                const stateRegionInput =
                    document.getElementById(
                        'state_region'
                    );


                // --------------------------------------------------------
                // Loading Text
                // --------------------------------------------------------

                addressInput.value =
                    'လိပ်စာရှာဖွေနေပါသည်...';


                townshipInput.value =
                    'မြို့နယ်ရှာဖွေနေပါသည်...';


                stateRegionInput.value =
                    'တိုင်းဒေသကြီး / ပြည်နယ်ရှာဖွေနေပါသည်...';


                fetch(
                        `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${latitude}&lon=${longitude}&accept-language=my`, {

                            headers: {

                                'Accept': 'application/json'

                            }

                        }
                    )
                    .then(
                        response => {

                            if (!response.ok) {

                                throw new Error(
                                    'Location service error'
                                );

                            }

                            return response.json();

                        }
                    )
                    .then(
                        data => {

                            const address =
                                data.address || {};


                            // ==================================================
                            // Address
                            // ==================================================

                            let fullAddress = '';


                            if (address.road) {

                                fullAddress +=
                                    address.road;

                            }


                            if (
                                address.house_number
                            ) {

                                fullAddress =
                                    address.house_number +
                                    ' ' +
                                    fullAddress;

                            }


                            if (
                                address.suburb &&
                                !fullAddress.includes(
                                    address.suburb
                                )
                            ) {

                                if (fullAddress) {

                                    fullAddress +=
                                        ', ';

                                }

                                fullAddress +=
                                    address.suburb;

                            }


                            if (
                                address.village &&
                                !fullAddress.includes(
                                    address.village
                                )
                            ) {

                                if (fullAddress) {

                                    fullAddress +=
                                        ', ';

                                }

                                fullAddress +=
                                    address.village;

                            }


                            // --------------------------------------------------
                            // Fallback Address
                            // --------------------------------------------------

                            if (!fullAddress) {

                                fullAddress =
                                    data.display_name ||
                                    'လိပ်စာအချက်အလက်မရှိပါ';

                            }


                            addressInput.value =
                                convertToMyanmarLocation(
                                    fullAddress
                                );


                            // ==================================================
                            // Township
                            // ==================================================

                            const township =
                                address.town ||
                                address.township ||
                                address.municipality ||
                                address.city_district ||
                                address.suburb ||
                                '';


                            townshipInput.value =
                                convertToMyanmarLocation(
                                    township ||
                                    'မြို့နယ်အချက်အလက်မရှိပါ'
                                );


                            // ==================================================
                            // State / Region
                            // ==================================================

                            const stateRegion =
                                address.state ||
                                address.region ||
                                address.province ||
                                '';


                            stateRegionInput.value =
                                convertToMyanmarLocation(
                                    stateRegion ||
                                    'တိုင်းဒေသကြီး / ပြည်နယ်အချက်အလက်မရှိပါ'
                                );


                            // ==================================================
                            // Popup
                            // ==================================================

                            buyerMarker
                                .bindPopup(`

                            <div style="
                                min-width:250px;
                                padding:8px;
                                text-align:center;
                            ">

                                <div style="
                                    color:#2563eb;
                                    font-size:15px;
                                    font-weight:800;
                                    margin-bottom:8px;
                                ">

                                    <i class="
                                        fa-solid
                                        fa-location-dot
                                    "></i>

                                    ရွေးချယ်ထားသော တည်နေရာ

                                </div>


                                <hr style="
                                    margin:8px 0;
                                    border-color:#e2e8f0;
                                ">


                                <div style="
                                    text-align:left;
                                    font-size:12px;
                                    line-height:1.8;
                                    color:#475569;
                                ">

                                    <strong>
                                        လိပ်စာ
                                    </strong>

                                    <br>

                                    ${addressInput.value}

                                    <br><br>

                                    <strong>
                                        မြို့နယ်
                                    </strong>

                                    <br>

                                    ${townshipInput.value}

                                    <br><br>

                                    <strong>
                                        တိုင်းဒေသကြီး / ပြည်နယ်
                                    </strong>

                                    <br>

                                    ${stateRegionInput.value}

                                    <br><br>

                                    <strong>
                                        Latitude
                                    </strong>

                                    ${latitude.toFixed(7)}

                                    <br>

                                    <strong>
                                        Longitude
                                    </strong>

                                    ${longitude.toFixed(7)}

                                </div>

                            </div>

                        `)
                                .openPopup();

                        }
                    )
                    .catch(
                        error => {

                            console.error(
                                'Reverse geocoding error:',
                                error
                            );


                            addressInput.value =
                                'လိပ်စာကို အလိုအလျောက် ရှာမတွေ့ပါ။';


                            townshipInput.value =
                                'မြို့နယ်ကို အလိုအလျောက် ရှာမတွေ့ပါ။';


                            stateRegionInput.value =
                                'တိုင်းဒေသကြီး / ပြည်နယ်ကို အလိုအလျောက် ရှာမတွေ့ပါ။';

                        }
                    );

            }


            // ============================================================
            // Myanmar Location Text
            // ============================================================

            function convertToMyanmarLocation(
                text
            ) {

                if (!text) {

                    return '';

                }


                return text

                    .replace(
                        /Mandalay/gi,
                        'မန္တလေး'
                    )

                    .replace(
                        /Yangon/gi,
                        'ရန်ကုန်'
                    )

                    .replace(
                        /Naypyidaw/gi,
                        'နေပြည်တော်'
                    )

                    .replace(
                        /Nay Pyi Taw/gi,
                        'နေပြည်တော်'
                    )

                    .replace(
                        /Sagaing/gi,
                        'စစ်ကိုင်း'
                    )

                    .replace(
                        /Magway/gi,
                        'မကွေး'
                    )

                    .replace(
                        /Bago/gi,
                        'ပဲခူး'
                    )

                    .replace(
                        /Shan/gi,
                        'ရှမ်း'
                    )

                    .replace(
                        /Kachin/gi,
                        'ကချင်'
                    )

                    .replace(
                        /Kayah/gi,
                        'ကယား'
                    )

                    .replace(
                        /Kayin/gi,
                        'ကရင်'
                    )

                    .replace(
                        /Chin/gi,
                        'ချင်း'
                    )

                    .replace(
                        /Mon/gi,
                        'မွန်'
                    )

                    .replace(
                        /Rakhine/gi,
                        'ရခိုင်'
                    )

                    .replace(
                        /Tanintharyi/gi,
                        'တနင်္သာရီ'
                    )

                    .replace(
                        /Ayeyarwady/gi,
                        'ဧရာဝတီ'
                    );

            }


            // ============================================================
            // Fix Map Size
            // ============================================================

            setTimeout(
                function() {

                    buyerMap.invalidateSize();

                },
                500
            );


            // ============================================================
            // Window Resize
            // ============================================================

            window.addEventListener(
                'resize',
                function() {

                    buyerMap.invalidateSize();

                }
            );

        });
    </script>
@endsection
