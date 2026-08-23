@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ကုမ္ပဏီအချက်အလက် အသေးစိတ်ကြည့်ရန် </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ကုမ္ပဏီအချက်အလက် အသေးစိတ်ကြည့်ရန်</li>
                </ol>
            </nav>
        </div>
        <hr>


        <div class="buyer-detail-wrapper">

            <div class="container buyer-detail-container">

                {{-- =====================================================
             HEADER
        ====================================================== --}}

                <div class="buyer-header">

                    <div class="buyer-title-area">

                        <div class="buyer-title-icon">

                            <i class="fa-solid fa-building"></i>

                        </div>


                        <div>

                            <h2 class="buyer-title">
                                ကုမ္ပဏီအချက်အလက်
                            </h2>

                            <p class="buyer-subtitle">
                                ကုမ္ပဏီ၏ အသေးစိတ်အချက်အလက်များကို ကြည့်ရှုနိုင်ပါသည်
                            </p>

                        </div>

                    </div>


                    {{-- EDIT BUTTON --}}

                    <a href="{{ route('BuyerProfile#buyerEdit') }}" class="buyer-edit-btn">

                        <i class="fa-solid fa-pen-to-square"></i>

                        ကုမ္ပဏီအချက်အလက်ပြင်ဆင်ရန်

                    </a>

                </div>



                {{-- =====================================================
             BUYER INFORMATION
        ====================================================== --}}

                <div class="buyer-info-grid">


                    {{-- BUSINESS NAME --}}

                    <div class="buyer-info-card">

                        <div class="buyer-info-content">

                            <div class="buyer-info-icon">

                                <i class="fa-solid fa-building"></i>

                            </div>


                            <div>

                                <div class="buyer-info-label">
                                    ကုမ္ပဏီအမည်
                                </div>

                                <div class="buyer-info-value">

                                    {{ $buyerDetail->business_name ?? 'အချက်အလက်မရှိပါ' }}

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- LICENSE NUMBER --}}

                    <div class="buyer-info-card">

                        <div class="buyer-info-content">

                            <div class="buyer-info-icon">

                                <i class="fa-solid fa-id-card"></i>

                            </div>


                            <div>

                                <div class="buyer-info-label">
                                    လိုင်စင်အမှတ်
                                </div>

                                <div class="buyer-info-value">

                                    {{ $buyerDetail->license_no ?? 'အချက်အလက်မရှိပါ' }}

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- PHONE --}}

                    <div class="buyer-info-card">

                        <div class="buyer-info-content">

                            <div class="buyer-info-icon">

                                <i class="fa-solid fa-phone"></i>

                            </div>


                            <div>

                                <div class="buyer-info-label">
                                    ဖုန်းနံပါတ်
                                </div>

                                <div class="buyer-info-value">

                                    {{ $phoneMM ?? 'အချက်အလက်မရှိပါ' }}

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- ADDRESS --}}

                    <div class="buyer-info-card">

                        <div class="buyer-info-content">

                            <div class="buyer-info-icon">

                                <i class="fa-solid fa-location-dot"></i>

                            </div>


                            <div>

                                <div class="buyer-info-label">
                                    လိပ်စာ
                                </div>

                                <div class="buyer-info-value">

                                    {{ $buyerDetail->address ?? 'အချက်အလက်မရှိပါ' }}

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="buyer-info-card">

                        <div class="buyer-info-content">

                            <div class="buyer-info-icon">

                                <i class="fa-solid fa-map-location-dot"></i>

                            </div>


                            <div>

                                <div class="buyer-info-label">
                                    မြို့နယ်
                                </div>

                                <div class="buyer-info-value">

                                    {{ $buyerDetail->township ?? 'အချက်အလက်မရှိပါ' }}

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- STATE / REGION --}}

                    <div class="buyer-info-card">

                        <div class="buyer-info-content">

                            <div class="buyer-info-icon">

                                <i class="fa-solid fa-map"></i>

                            </div>


                            <div>

                                <div class="buyer-info-label">
                                    တိုင်းဒေသကြီး / ပြည်နယ်
                                </div>

                                <div class="buyer-info-value">

                                    {{ $buyerDetail->state_region ?? 'အချက်အလက်မရှိပါ' }}

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- COORDINATES --}}

                    <div class="buyer-info-card">

                        <div class="buyer-info-content">

                            <div class="buyer-info-icon">

                                <i class="fa-solid fa-location-crosshairs"></i>

                            </div>


                            <div>

                                <div class="buyer-info-label">
                                    တည်နေရာ
                                </div>

                                <div class="buyer-info-value">

                                    @if ($buyerDetail->latitude && $buyerDetail->longitude)
                                        {{ $latitudeMM }}
                                        ,
                                        {{ $longitudeMM }}
                                    @else
                                        တည်နေရာမရှိပါ
                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>


                </div>



                {{-- =====================================================
             MAP
        ====================================================== --}}

                <div class="buyer-map-card">


                    <div class="buyer-map-header">

                        <div class="buyer-map-header-icon">

                            <i class="fa-solid fa-map-location-dot"></i>

                        </div>


                        <div>

                            <h3 class="buyer-map-title">

                                ကုမ္ပဏီတည်နေရာ

                            </h3>


                            <p class="buyer-map-description">

                                မြေပုံပေါ်တွင် ကုမ္ပဏီ၏ တည်နေရာကို ကြည့်ရှုနိုင်ပါသည်

                            </p>

                        </div>

                    </div>


                    {{-- MAP --}}

                    @if (!empty($buyerDetail->latitude) && !empty($buyerDetail->longitude))
                        <div id="profileLocationMap"></div>
                    @else
                        <div class="buyer-no-location">

                            <i class="fa-solid fa-map-location-dot"></i>

                            <div>

                                ကုမ္ပဏီ၏ တည်နေရာအချက်အလက် မရှိသေးပါ။

                            </div>

                        </div>
                    @endif


                </div>

            </div>

        </div>
    </div>
@endsection


@section('MapJS')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ============================================================
            // Buyer Location
            // Database ထဲက Latitude / Longitude
            // ============================================================

            const profileLatitude =
                @json($buyerDetail->latitude ?? null);


            const profileLongitude =
                @json($buyerDetail->longitude ?? null);


            // ============================================================
            // Buyer Information
            // ============================================================

            const profileName =
                @json($buyerDetail->business_name ?? 'ကုမ္ပဏီ');


            const profileAddress =
                @json($buyerDetail->address ?? '');


            const profileStateRegion =
                @json($buyerDetail->state_region ?? '');


            // ============================================================
            // Check Profile Location
            // ============================================================

            const hasProfileLocation =
                profileLatitude !== null &&
                profileLongitude !== null &&
                profileLatitude !== '' &&
                profileLongitude !== '' &&
                !isNaN(parseFloat(profileLatitude)) &&
                !isNaN(parseFloat(profileLongitude));


            // ============================================================
            // Create Map Only If Location Exists
            // ============================================================

            if (hasProfileLocation) {

                const latitude =
                    parseFloat(profileLatitude);


                const longitude =
                    parseFloat(profileLongitude);


                console.log(
                    'Buyer Latitude:',
                    latitude
                );


                console.log(
                    'Buyer Longitude:',
                    longitude
                );


                // ========================================================
                // Create Leaflet Map
                // ========================================================

                const profileMap =
                    L.map(
                        'profileLocationMap', {

                            zoomControl: true,

                            attributionControl: true,

                            dragging: true,

                            scrollWheelZoom: true,

                            doubleClickZoom: true,

                            touchZoom: true

                        }
                    );


                // ========================================================
                // OpenStreetMap
                // ========================================================

                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {

                        maxZoom: 19,

                        attribution: '&copy; OpenStreetMap contributors'

                    }
                ).addTo(profileMap);


                // ========================================================
                // Set Map Center
                // ========================================================

                profileMap.setView(
                    [
                        latitude,
                        longitude
                    ],
                    17
                );


                // ========================================================
                // Custom Buyer Location Icon
                // ========================================================

                const profileLocationIcon =
                    L.divIcon({

                        className: 'custom-profile-marker',

                        html: `

                        <div class="profile-marker-wrapper">

                            <div class="profile-marker">

                                <i class="
                                    fa-solid
                                    fa-location-dot
                                "></i>

                            </div>

                        </div>

                    `,

                        iconSize: [
                            70,
                            70
                        ],

                        iconAnchor: [
                            35,
                            63
                        ],

                        popupAnchor: [
                            0,
                            -60
                        ]

                    });


                // ========================================================
                // Create Marker
                // ========================================================

                const profileMarker =
                    L.marker(
                        [
                            latitude,
                            longitude
                        ], {

                            icon: profileLocationIcon,

                            zIndexOffset: 1000

                        }
                    ).addTo(profileMap);


                // ========================================================
                // Marker Popup
                // ========================================================

                profileMarker.bindPopup(`

                <div style="
                    min-width:270px;
                    text-align:center;
                    padding:8px;
                ">

                    <div style="
                        color:#2563eb;
                        font-size:16px;
                        font-weight:800;
                        margin-bottom:10px;
                    ">

                        <i class="
                            fa-solid
                            fa-building
                        "></i>

                        ကုမ္ပဏီတည်နေရာ

                    </div>


                    <div style="
                        color:#64748b;
                        font-size:13px;
                        font-weight:700;
                        margin-bottom:10px;
                    ">

                        ${profileName}

                    </div>


                    <hr style="
                        margin:8px 0 12px;
                        border-color:#e2e8f0;
                    ">


                    <div style="
                        text-align:left;
                        font-size:12px;
                        line-height:1.9;
                        color:#475569;
                    ">


                        <div style="
                            margin-bottom:6px;
                        ">

                            <strong>
                                လိပ်စာ
                            </strong>

                            <br>

                            ${profileAddress || 'အချက်အလက်မရှိပါ'}

                        </div>


                        <div style="
                            margin-bottom:6px;
                        ">

                            <strong>
                                တိုင်းဒေသကြီး / ပြည်နယ်
                            </strong>

                            <br>

                            ${profileStateRegion || 'အချက်အလက်မရှိပါ'}

                        </div>


                        <div>

                            <strong>
                                Latitude
                            </strong>

                            ${latitude.toFixed(7)}

                        </div>


                        <div>

                            <strong>
                                Longitude
                            </strong>

                            ${longitude.toFixed(7)}

                        </div>

                    </div>

                </div>

            `);


                // ========================================================
                // Open Popup Automatically
                // ========================================================

                profileMarker.openPopup();


                // ========================================================
                // Fix Leaflet Map Size
                // ========================================================

                setTimeout(function() {

                    profileMap.invalidateSize();

                }, 300);


                // ========================================================
                // Window Resize
                // ========================================================

                window.addEventListener(
                    'resize',
                    function() {

                        profileMap.invalidateSize();

                    }
                );

            } else {

                console.log(
                    'Buyer location မရှိပါ။'
                );

            }

        });
    </script>
@endsection
