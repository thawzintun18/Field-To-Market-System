@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ဝယ်ယူအော်ဒါအသေးစိတ်
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb align-items-center mb-0 lh-1">
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('broker#brokerDashboard') }}">
                            <i class="ri-home-8-line fs-15 text-primary me-1">
                            </i>
                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none" href="{{ route('buyerOrder#list') }}">
                            <span class="text-body fs-14 hover">
                                ဝယ်ယူအော်ဒါစာရင်း
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <span class="text-secondary">
                            ဝယ်ယူအော်ဒါအသေးစိတ်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- ============================================================ COMPANY ORDER DETAIL ============================================================ --}}
        <div class="container-fluid py-4 order-detail-page"> {{-- ========================================================= HERO HEADER ========================================================== --}}
            <div class="order-hero mb-4">
                <div class="hero-content">
                    <div class="hero-icon"> <i class="fa-solid fa-cart-shopping"></i> </div>
                    <div> <span class="hero-small-title"> COMPANY ORDER </span>
                        <h2 class=" text-white"> ကုမ္ပဏီအော်ဒါ အသေးစိတ် </h2>
                        <p> အဝယ်ဒိုင်မှ လက်ခံရရှိထားသော ကုမ္ပဏီအော်ဒါအချက်အလက်များ </p>
                    </div>
                </div>
                <div class="hero-decoration hero-decoration-1"></div>
                <div class="hero-decoration hero-decoration-2"></div>
            </div> {{-- ========================================================= COMPANY + STATUS ========================================================== --}} <div class="row g-4 mb-4"> {{-- COMPANY INFORMATION --}} <div class="col-lg-8">
                    <div class="modern-card company-card">
                        <div class="card-top-line"></div>
                        <div class="card-heading">
                            <div class="heading-icon company-icon"> <i class="fa-solid fa-building"></i> </div>
                            <div> <span>BUYER INFORMATION</span>
                                <h4> ကုမ္ပဏီအချက်အလက် </h4>
                            </div>
                        </div>
                        <div class="company-content">
                            <div class="company-avatar"> <i class="fa-solid fa-city"></i> </div>
                            <div class="company-info">
                                <h3> {{ $buyerOrders[0]->business_name ?? 'အချက်အလက်မရှိပါ' }} </h3>
                                <div class="phone-box"> <i class="fa-solid fa-phone"></i> <span>
                                        {{ $buyerOrders[0]->phone ?? 'ဖုန်းနံပါတ်မရှိပါ' }} </span> </div>
                            </div>
                        </div>
                    </div>
                </div> {{-- $buyerOrders[0] STATUS --}} <div class="col-lg-4">
                    <div class="status-card">
                        <div class="status-icon">
                            @if ($buyerOrders[0]->status == 'pending')
                                <i class="fa-solid fa-clock"></i>
                            @elseif($buyerOrders[0]->status == 'accepted')
                                <i class="fa-solid fa-circle-check"></i>
                            @elseif($buyerOrders[0]->status == 'completed')
                                <i class="fa-solid fa-check-double"></i>
                            @elseif($buyerOrders[0]->status == 'cancelled')
                                <i class="fa-solid fa-circle-xmark"></i>
                            @else
                                <i class="fa-solid fa-file-circle-check"></i>
                            @endif
                        </div> <span class="status-label"> ORDER STATUS </span>
                        <h4 class=" text-white"> အော်ဒါအခြေအနေ </h4>
                        <div class="status-badge status-{{ strtolower($buyerOrders[0]->status ?? 'pending') }}">
                            {{-- {{ $buyerOrders[0]->status ?? 'pending' }}  --}}
                            @if ($buyerOrders[0]->status == 'pending')
                                အော်ဒါအသစ်
                            @elseif($buyerOrders[0]->status == 'processing')
                                ဝယ်ယူဆောင်ရွက်နေသည်
                            @elseif($buyerOrders[0]->status == 'partial')
                                တစ်စိတ်တစ်ပိုင်း ဖြည့်ဆည်းထားသည်
                            @elseif($buyerOrders[0]->status == 'fulfilled')
                                အော်ဒါပြည့်စုံပြီး
                            @elseif($buyerOrders[0]->status == 'cancelled')
                                အော်ဒါပယ်ဖျက်ထားသည်
                            @endif
                        </div>
                    </div>
                </div>
            </div> {{-- ========================================================= ORDER INFORMATION ========================================================== --}} <div class="modern-card mb-4">
                <div class="card-heading">
                    <div class="heading-icon crop-icon"> <i class="fa-solid fa-wheat-awn"></i> </div>
                    <div> <span>ORDER INFORMATION</span>
                        <h4> အော်ဒါအချက်အလက် </h4>
                    </div>
                </div>
                <div class="row g-4 mt-1"> {{-- CROP --}} <div class="col-md-6 col-xl-3">
                        <div class="info-tile crop-tile">
                            <div class="tile-icon"> <i class="fa-solid fa-seedling"></i> </div>
                            <div> <small> သီးနှံ </small>
                                <h5> {{ $buyerOrders[0]->crop_name ?? '-' }} </h5>
                            </div>
                        </div>
                    </div> {{-- QUANTITY --}} <div class="col-md-6 col-xl-3">
                        <div class="info-tile quantity-tile">
                            <div class="tile-icon"> <i class="fa-solid fa-boxes-stacked"></i> </div>
                            <div> <small> လိုအပ်သောပမာဏ </small>
                                <h5> {{ $buyerOrders[0]->quantity_required ?? '-' }}

                                    @if ($buyerOrders[0]->unit == 'basket')
                                        တင်း
                                    @elseif ($buyerOrders[0]->unit == 'viss')
                                        ပိဿာ
                                    @elseif ($buyerOrders[0]->unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($buyerOrders[0]->unit == 'ton')
                                        တန်
                                    @endif

                                </h5>
                            </div>
                        </div>
                    </div> {{-- PRICE --}} <div class="col-md-6 col-xl-3">
                        <div class="info-tile price-tile">
                            <div class="tile-icon"> <i class="fa-solid fa-money-bill-trend-up"></i> </div>
                            <div> <small> မျှော်မှန်းဈေးနှုန်း </small>
                                <h5> {{ $buyerOrders[0]->expected_price_range ?? '-' }} </h5>
                            </div>
                        </div>
                    </div> {{-- DATE --}} <div class="col-md-6 col-xl-3">
                        <div class="info-tile date-tile">
                            <div class="tile-icon"> <i class="fa-solid fa-calendar-days"></i> </div>
                            <div> <small> လိုအပ်သည့်ရက် </small>
                                <h5> {{ $buyerOrders[0]->needed_by_date ?? '-' }} </h5>
                                @if ($buyerOrders[0]->is_needed_date_expired)
                                    <div class="mt-2">
                                        <span
                                            class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-3 py-2"
                                            style="line-height: 20px;">
                                            <i class="fas fa-calendar-xmark me-1"></i>
                                            လိုအပ်သည့်ရက် <br> ကျော်လွန်နေပါသည်
                                        </span>
                                    </div>
                                @endif
                            </div>

                        </div>

                    </div>
                </div>
            </div> {{-- ========================================================= QUALITY REQUIREMENT ========================================================== --}} <div class="modern-card quality-card mb-4">
                <div class="card-heading">
                    {{-- <div class="heading-icon quality-icon"> <i class="fa-solid fa-award"></i> </div> --}}
                    <div> <span>QUALITY REQUIREMENT</span>
                        <h4> အရည်အသွေးလိုအပ်ချက် </h4>
                    </div>
                </div>
                <div class="quality-content">
                    <div class="quality-mark"> <i class="fa-solid fa-quote-left"></i> </div>
                    <div class="quality-text">
                        Grade{{ $buyerOrders[0]->quality_requirement ?? 'အရည်အသွေးလိုအပ်ချက် မဖော်ပြထားပါ။' }}
                    </div>
                </div>
            </div> {{-- ========================================================= LOCATION INFORMATION ========================================================== --}} <div class="row g-4 mb-4"> {{-- ADDRESS --}} <div class="col-lg-5">
                    <div class="modern-card location-info-card h-100">
                        <div class="card-heading">
                            <div class="heading-icon location-icon"> <i class="fa-solid fa-location-dot"></i> </div>
                            <div> <span>DELIVERY LOCATION</span>
                                <h4> ပို့ဆောင်ရမည့်နေရာ </h4>
                            </div>
                        </div>
                        <div class="location-details">
                            <div class="location-row">
                                <div class="location-row-icon"> <i class="fa-solid fa-map-location-dot"></i> </div>
                                <div> <small> လိပ်စာ </small>
                                    <p> {{ $buyerOrders[0]->address ?? '-' }} </p>
                                </div>
                            </div>
                            <div class="location-row">
                                <div class="location-row-icon"> <i class="fa-solid fa-city"></i> </div>
                                <div> <small> မြို့နယ် </small>
                                    <p> {{ $buyerOrders[0]->township ?? '-' }} </p>
                                </div>
                            </div>
                            <div class="location-row">
                                <div class="location-row-icon"> <i class="fa-solid fa-map"></i> </div>
                                <div> <small> တိုင်းဒေသကြီး / ပြည်နယ် </small>
                                    <p> {{ $buyerOrders[0]->state_region ?? '-' }} </p>
                                </div>
                            </div> {{-- COORDINATES --}} <div class="coordinate-box">
                                <div> <span> <i class="fa-solid fa-globe"></i> Latitude </span> <strong>
                                        {{ $buyerOrders[0]->latitude ?? '-' }} </strong> </div>
                                <div> <span> <i class="fa-solid fa-globe"></i> Longitude </span> <strong>
                                        {{ $buyerOrders[0]->longitude ?? '-' }} </strong> </div>
                            </div>
                        </div>
                    </div>
                </div> {{-- MAP --}} <div class="col-lg-7">
                    <div class="modern-card map-card h-100">
                        <div class="map-header">
                            <div>
                                <div class="map-title-icon"> <i class="fa-solid fa-map-location-dot"></i> </div>
                                <div> <span> ORDER LOCATION </span>
                                    <h4> အော်ဒါတည်နေရာ </h4>
                                </div>
                            </div>
                            <div class="map-live"> <span class="live-dot"></span> LIVE LOCATION </div>
                        </div>
                        <div id="profileLocationMap" class="profile-location-map"> </div>
                    </div>
                </div>
            </div> {{-- ========================================================= BOTTOM SUMMARY ========================================================== --}} <div class="summary-banner">
                <div class="summary-icon"> <i class="fa-solid fa-circle-info"></i> </div>
                <div> <strong> အော်ဒါအချက်အလက် </strong>
                    <p> ကုမ္ပဏီမှ တောင်းဆိုထားသော သီးနှံ၊ အရည်အသွေး၊ ပမာဏနှင့် ပို့ဆောင်ရမည့်နေရာ အချက်အလက်များကို အထက်တွင်
                        ဖော်ပြထားပါသည်။ </p>
                </div>
            </div>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                <h3>ငွေတောင်းခံလွှာစာရင်း</h3>
                <div class=" d-md-flex justify-content-end gap-2">
                    <form action="" method="get">
                        <div class="input-group mt-3">
                            <input type="text" name="searchKey" value="{{ request('searchKey') }}"
                                class=" form-control" placeholder="Enter Search Key...">
                            <button type="submit" class=" btn bg-dark text-white"> <i
                                    class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </form>
                    <div class="d-flex justify-content-end">

                        <div class="">

                            @if ($buyer_invoice)
                                <button class="btn btn-success fs-16 fw-normal text-white mt-md-3 mt-3">
                                    ငွေတောင်းခံလွှာ ဖန်တီးပြီးဖြစ်ပါသည်
                                </button>
                            @else
                                @if ($hasPaymentMethod)
                                    @if ($buyerOrders[0]->status == 'fulfilled')
                                        @if ($buyerOrders[0]->is_needed_date_expired)
                                            <button class="btn btn-info fs-16 fw-normal text-white mt-md-0 mt-2"
                                                style="line-height: 30px" disabled>ငွေတောင်းခံလွှာ
                                                အသစ် <br> ထည့်သွင်းရန်
                                                <div class="mt-2">
                                                    <span
                                                        class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-3 py-2">
                                                        <i class="fas fa-calendar-xmark me-1"></i>
                                                        လိုအပ်သည့်ရက် ကျော်လွန်နေပါသည်
                                                    </span>

                                                    <div class="small text-danger mt-1" style="line-height: 30px;">
                                                        ကုမ္ပဏီဘက်မှ ရက်စွဲပြန်ပြင်ပေးခြင်းကို <br>
                                                        စောင့်ရန်လိုအပ်ပါသည်။
                                                    </div>
                                                </div>
                                            </button>
                                        @else
                                            <a href="{{ route('invoice#directPage', $buyerOrders[0]->id) }}"
                                                class="btn btn-info fs-16 fw-normal text-white mt-md-0 mt-2"
                                                style="line-height: 30px">ငွေတောင်းခံလွှာ
                                                အသစ် <br> ထည့်သွင်းရန်</a>
                                        @endif
                                    @endif
                                @else
                                    @if ($buyerOrders[0]->status == 'fulfilled')
                                        <button class="btn btn-info fs-16 fw-normal text-white mt-md-0 mt-2"
                                            style="line-height: 30px" disabled>ငွေတောင်းခံလွှာ
                                            အသစ် <br> ထည့်သွင်းရန်
                                            <small class="text-danger d-block mt-2">
                                                ငွေလက်ခံအကောင့် မထည့်သွင်းရသေးပါ။ <br> ဦးစွာ ငွေလက်ခံအကောင့်
                                                ထည့်သွင်းပေးပါ။
                                            </small>
                                        </button>
                                    @endif
                                @endif
                            @endif

                        </div>

                    </div>
                </div>
            </div>
            <div class="default-table-area mx-minus-1 table-to-do-list">
                <div class="table-responsive">
                    <table class="table align-middle w-100">
                        <thead>
                            <tr>
                                <th class="fw-medium" scope="col">
                                    ငွေတောင်းခံလွှာအမှတ်
                                </th>
                                <th class="fw-medium" scope="col">
                                    တစ်
                                    @if ($unit == 'basket')
                                        တင်း
                                    @elseif ($unit == 'viss')
                                        ပိဿာ
                                    @elseif ($unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($unit == 'ton')
                                        တန်
                                    @endif ဈေးနှုန်း
                                </th>
                                <th class="fw-medium" scope="col">
                                    စုစုပေါင်းကျသင့်ငွေ
                                </th>
                                <th class="fw-medium" scope="col">
                                    အခြေအနေ
                                </th>
                                <th class="fw-medium" scope="col">
                                    ထုတ်ပေးသည့်ရက်စွဲ
                                </th>
                                <th class="fw-medium" scope="col">
                                    လုပ်ဆောင်ချက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($invoice->count() > 0)
                                @foreach ($invoice as $item)
                                    <tr>
                                        <td class="text-secondary">
                                            {{ $item->invoice_no }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->unit_price }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->total_amount }}ကျပ်
                                        </td>
                                        <td class="text-secondary">
                                            @if ($item->status == 'pending')
                                                ကုမ္ပဏီ မပေးရသေး
                                            @elseif($item->status == 'partial_paid')
                                                တစ်စိတ်တစ်ပိုင်းပေးပြီး
                                            @elseif($item->status == 'paid')
                                                အပြည့်ပေးပြီး
                                            @endif
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->issued_at }}
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end" style="gap: 12px;">
                                                <div class=" d-flex justify-content-center">
                                                    @if ($item->status == 'pending')
                                                        <a href="{{ route('invoice#edit', $item->id) }}"
                                                            class="mx-1"><i
                                                                class="fa-solid fa-pen-to-square text-primary fs-4"></i></a>
                                                    @endif

                                                    @if ($item->status == 'partial_paid' || $item->status == 'paid')
                                                        <a href="{{ route('brokerPayment#list', $item->id) }}"
                                                            class=" text-decoration-none text-primary">ငွေပေးချေထားမှုများကိုကြည့်ရန်</a>
                                                    @endif

                                                    @if ($item->status == 'pending' || $item->status == 'paid')
                                                        <button class="mx-1 border-0 bg-transparent"
                                                            onclick="DeleteData({{ $item->id }})"><i
                                                                class="fa-solid fa-trash text-danger fs-4"></i></button>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class=" text-primary text-center">
                                        ငွေတောင်းခံလွှာများ မရှိသေးပါ</td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span>{{ $invoice->links() }}</span>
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

                    Swal.fire({
                        title: "ဖျက်ပြီးပါပြီ!",
                        text: "ငွေတောင်းခံလွှာကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/broker/invoice/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection

@section('MapJs')
    {{-- <script>
        // ============================================================
        // Buyer Order Detail Location Map
        // ============================================================

        // Database ထဲက Latitude / Longitude
        const profileLatitude =
            @json($buyerOrders[0]->latitude ?? null);

        const profileLongitude =
            @json($buyerOrders[0]->latitude ?? null);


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
                'Company Order Latitude:',
                latitude
            );

            console.log(
                'Company Order Longitude:',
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
            // Custom Company Order Location Icon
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
                )
                .addTo(profileMap);


            // ========================================================
            // Marker Popup
            // ========================================================

            profileMarker.bindPopup(`

        <div style="
            min-width:240px;
            text-align:center;
            padding:8px;
        ">

            <div style="
                color:#dc2626;
                font-size:16px;
                font-weight:800;
                margin-bottom:10px;
            ">

                <i class="
                    fa-solid
                    fa-location-dot
                "></i>

                ကုမ္ပဏီအော်ဒါတည်နေရာ

            </div>


            <hr style="
                margin:8px 0;
            ">


            <div style="
                text-align:left;
                font-size:13px;
                line-height:1.9;
                color:#475569;
            ">

                <div>

                    <strong>
                        Latitude:
                    </strong>

                    ${latitude.toFixed(7)}

                </div>


                <div>

                    <strong>
                        Longitude:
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

            setTimeout(
                function() {

                    profileMap.invalidateSize();

                },
                300
            );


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
                'Company Order location မရှိပါ။'
            );


            // ========================================================
            // No Location Message
            // ========================================================

            const mapElement =
                document.getElementById(
                    'profileLocationMap'
                );


            if (mapElement) {

                mapElement.innerHTML = `

            <div style="
                height:100%;
                display:flex;
                align-items:center;
                justify-content:center;
                flex-direction:column;
                gap:10px;
                background:#f8fafc;
                color:#94a3b8;
            ">

                <i
                    class="
                        fa-solid
                        fa-location-crosshairs
                    "
                    style="
                        font-size:42px;
                        color:#cbd5e1;
                    "
                ></i>

                <strong>
                    တည်နေရာအချက်အလက် မရှိပါ
                </strong>

                <small>
                    Latitude / Longitude မရှိသေးပါ။
                </small>

            </div>

        `;

            }

        }
    </script> --}}

    <script>
        // ============================================================
        // Buyer Order Detail - Company Order Location Map
        // ============================================================

        document.addEventListener('DOMContentLoaded', function() {

            /*
            |--------------------------------------------------------------------------
            | Database Latitude / Longitude
            |--------------------------------------------------------------------------
            */

            const profileLatitude =
                @json($buyerOrders[0]->latitude ?? null);

            const profileLongitude =
                @json($buyerOrders[0]->longitude ?? null);


            /*
            |--------------------------------------------------------------------------
            | Map Element
            |--------------------------------------------------------------------------
            */

            const mapElement =
                document.getElementById('profileLocationMap');


            /*
            |--------------------------------------------------------------------------
            | Check Location
            |--------------------------------------------------------------------------
            */

            const hasProfileLocation =
                profileLatitude !== null &&
                profileLongitude !== null &&
                profileLatitude !== '' &&
                profileLongitude !== '' &&
                !isNaN(parseFloat(profileLatitude)) &&
                !isNaN(parseFloat(profileLongitude));


            /*
            |--------------------------------------------------------------------------
            | No Location
            |--------------------------------------------------------------------------
            */

            if (!hasProfileLocation) {

                console.log(
                    'Company Order Location မရှိပါ။'
                );


                if (mapElement) {

                    mapElement.innerHTML = `

                    <div style="
                        height:100%;
                        min-height:300px;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        flex-direction:column;
                        gap:10px;
                        background:#f8fafc;
                        color:#94a3b8;
                        border-radius:12px;
                    ">

                        <i
                            class="
                                fa-solid
                                fa-location-crosshairs
                            "
                            style="
                                font-size:42px;
                                color:#cbd5e1;
                            "
                        ></i>

                        <strong>
                            တည်နေရာအချက်အလက် မရှိပါ
                        </strong>

                        <small>
                            Latitude / Longitude မရှိသေးပါ။
                        </small>

                    </div>

                `;
                }

                return;
            }


            /*
            |--------------------------------------------------------------------------
            | Convert Latitude / Longitude
            |--------------------------------------------------------------------------
            */

            const latitude =
                parseFloat(profileLatitude);

            const longitude =
                parseFloat(profileLongitude);


            console.log(
                'Company Order Latitude:',
                latitude
            );

            console.log(
                'Company Order Longitude:',
                longitude
            );


            /*
            |--------------------------------------------------------------------------
            | Create Leaflet Map
            |--------------------------------------------------------------------------
            */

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


            /*
            |--------------------------------------------------------------------------
            | OpenStreetMap
            |--------------------------------------------------------------------------
            */

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,

                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(profileMap);


            /*
            |--------------------------------------------------------------------------
            | Set Map Center
            |--------------------------------------------------------------------------
            */

            profileMap.setView(
                [
                    latitude,
                    longitude
                ],
                17
            );


            /*
            |--------------------------------------------------------------------------
            | Custom Company Location Icon
            |--------------------------------------------------------------------------
            */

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


            /*
            |--------------------------------------------------------------------------
            | Create Marker
            |--------------------------------------------------------------------------
            */

            const profileMarker =
                L.marker(
                    [
                        latitude,
                        longitude
                    ], {
                        icon: profileLocationIcon,

                        zIndexOffset: 1000
                    }
                )
                .addTo(profileMap);


            /*
            |--------------------------------------------------------------------------
            | Popup
            |--------------------------------------------------------------------------
            */

            profileMarker.bindPopup(`

            <div style="
                min-width:240px;
                text-align:center;
                padding:8px;
            ">

                <div style="
                    color:#dc2626;
                    font-size:16px;
                    font-weight:800;
                    margin-bottom:10px;
                ">

                    <i class="
                        fa-solid
                        fa-location-dot
                    "></i>

                    ကုမ္ပဏီအော်ဒါတည်နေရာ

                </div>


                <hr style="
                    margin:8px 0;
                ">


                <div style="
                    text-align:left;
                    font-size:13px;
                    line-height:1.9;
                    color:#475569;
                ">

                    <div>

                        <strong>
                            Latitude:
                        </strong>

                        ${latitude.toFixed(8)}

                    </div>


                    <div>

                        <strong>
                            Longitude:
                        </strong>

                        ${longitude.toFixed(8)}

                    </div>

                </div>

            </div>

        `);


            /*
            |--------------------------------------------------------------------------
            | Open Popup Automatically
            |--------------------------------------------------------------------------
            */

            profileMarker.openPopup();


            /*
            |--------------------------------------------------------------------------
            | Fix Map Size
            |--------------------------------------------------------------------------
            */

            setTimeout(
                function() {

                    profileMap.invalidateSize();

                    profileMap.setView(
                        [
                            latitude,
                            longitude
                        ],
                        17
                    );

                },
                300
            );


            /*
            |--------------------------------------------------------------------------
            | Window Resize
            |--------------------------------------------------------------------------
            */

            window.addEventListener(
                'resize',
                function() {

                    profileMap.invalidateSize();

                }
            );

        });
    </script>
@endsection
