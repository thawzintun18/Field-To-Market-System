@extends('admin.layout.main')
@section('css')
    <style>
        /* =========================================
            PAGE
            ========================================= */

        .buyer-order-page {
            min-height: 100vh;
            padding: 25px 0 50px;

            background:
                radial-gradient(circle at top left,
                    rgba(34, 197, 94, 0.10),
                    transparent 35%),
                radial-gradient(circle at bottom right,
                    rgba(16, 185, 129, 0.10),
                    transparent 35%),
                #f6faf7;
        }


        /* =========================================
           HEADER
            ========================================= */

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            padding: 20px 5px;
        }

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;

            color: #16803a;
            text-decoration: none;

            font-size: 14px;
            font-weight: 600;

            transition: all .3s ease;
        }

        .back-btn:hover {
            color: #0b5d29;
            transform: translateX(-5px);
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;

            color: #173b25;
            font-size: 28px;
            font-weight: 800;
        }

        .title-icon {
            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 15px;

            color: white;

            background: linear-gradient(135deg,
                    #16a34a,
                    #059669);

            box-shadow:
                0 10px 25px rgba(22, 163, 74, .25);
        }

        .page-subtitle {
            margin: 5px 0 0 60px;

            color: #6b7d72;
            font-size: 14px;
        }


        /* =========================================
           STATUS
            ========================================= */

        .status-box {
            padding-bottom: 10px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            padding: 10px 18px;

            border-radius: 30px;

            font-size: 13px;
            font-weight: 700;
        }

        .status-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        .status-badge.pending {
            color: #9a6700;
            background: #fff7d6;
        }

        .status-badge.pending .status-dot {
            background: #eab308;
        }

        .status-badge.approved {
            color: #087f3b;
            background: #dcfce7;
        }

        .status-badge.approved .status-dot {
            background: #16a34a;
        }

        .status-badge.rejected {
            color: #b42318;
            background: #fee4e2;
        }

        .status-badge.rejected .status-dot {
            background: #ef4444;
        }

        .status-badge.default {
            color: #475569;
            background: #e2e8f0;
        }


        /* =========================================
           CARDS
            ========================================= */

        .detail-card,
        .map-card,
        .summary-card,
        .station-card {

            background: rgba(255, 255, 255, .92);

            border: 1px solid rgba(22, 163, 74, .10);

            border-radius: 20px;

            box-shadow:
                0 10px 30px rgba(20, 83, 45, .07);

            margin-bottom: 20px;

            transition:
                transform .35s ease,
                box-shadow .35s ease,
                border-color .35s ease;
        }

        .detail-card {
            padding: 25px;
        }

        .detail-card:hover,
        .map-card:hover,
        .summary-card:hover,
        .station-card:hover {

            transform: translateY(-5px);

            border-color: rgba(22, 163, 74, .25);

            box-shadow:
                0 18px 40px rgba(20, 83, 45, .12);
        }


        /* =========================================
            CARD HEADING
            ========================================= */

        .card-heading {
            display: flex;
            align-items: center;
            gap: 14px;

            margin-bottom: 25px;
        }

        .heading-icon {

            width: 48px;
            height: 48px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 14px;

            font-size: 23px;
        }

        .buyer-icon {
            color: #047857;
            background: #d1fae5;
        }

        .crop-icon {
            color: #15803d;
            background: #dcfce7;
        }

        .location-icon {
            color: #0891b2;
            background: #cffafe;
        }

        .card-heading h5 {
            margin: 0;

            color: #173b25;

            font-size: 18px;
            font-weight: 800;
        }

        .card-heading span {
            display: block;

            margin-top: 3px;

            color: #84948a;
            font-size: 12px;
        }


        /* =========================================
            INFO ITEM
            ========================================= */

        .info-item {
            display: flex;
            align-items: center;
            gap: 13px;

            padding: 15px;

            border-radius: 14px;

            background: #f7fbf8;

            transition: all .3s ease;
        }

        .info-item:hover {
            background: #ecfdf3;
            transform: translateX(4px);
        }

        .info-icon {
            width: 40px;
            height: 40px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #15803d;
            background: white;

            border-radius: 11px;

            box-shadow: 0 4px 10px rgba(0, 0, 0, .05);
        }

        .info-item small {
            display: block;

            color: #829088;
            font-size: 11px;
            margin-bottom: 3px;
        }

        .info-item strong {
            color: #25372b;
            font-size: 14px;
        }


        /* =========================================
            ORDER INFO
            ========================================= */

        .order-info-box {

            padding: 20px;

            min-height: 120px;

            border-radius: 16px;

            background:
                linear-gradient(135deg,
                    #f0fdf4,
                    #f8fffa);

            border: 1px solid #dcfce7;

            transition: all .3s ease;
        }

        .order-info-box:hover {
            transform: scale(1.02);

            box-shadow:
                0 10px 25px rgba(22, 163, 74, .10);
        }

        .order-info-box .label {

            display: flex;
            align-items: center;
            gap: 7px;

            color: #6b7d72;
            font-size: 12px;
            font-weight: 600;
        }

        .order-info-box h4 {

            margin: 15px 0 0;

            color: #166534;

            font-size: 22px;
            font-weight: 800;
        }

        .order-info-box h4 small {
            font-size: 13px;
            color: #64748b;
        }


        /* =========================================
            QUALITY
            ========================================= */

        .quality-box {

            padding: 18px;

            border-left: 4px solid #16a34a;

            border-radius: 12px;

            background: #f0fdf4;
        }

        .quality-title {

            display: flex;
            align-items: center;
            gap: 8px;

            color: #166534;

            font-size: 14px;
            font-weight: 800;
        }

        .quality-title i {
            font-size: 20px;
        }

        .quality-box p {

            margin: 10px 0 0;

            color: #526359;

            line-height: 1.7;
        }


        /* =========================================
            LOCATION
            ========================================= */

        .location-detail {
            display: grid;
            gap: 12px;
        }

        .location-row {

            display: flex;
            align-items: center;
            gap: 13px;

            padding: 14px;

            border-radius: 13px;

            background: #f8faf9;

            transition: all .3s ease;
        }

        .location-row:hover {
            background: #ecfdf3;
            transform: translateX(5px);
        }

        .location-row>i {

            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #16a34a;
            background: white;

            border-radius: 10px;

            font-size: 19px;
        }

        .location-row small {

            display: block;

            color: #89968e;
            font-size: 11px;
        }

        .location-row strong {

            display: block;

            margin-top: 3px;

            color: #27392e;
            font-size: 14px;
        }


        /* =========================================
            STATION CARD
            ========================================= */

        .station-card {

            padding: 20px;

            display: flex;
            align-items: center;
            gap: 15px;
        }

        .station-icon {

            width: 52px;
            height: 52px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 15px;

            color: white;

            background:
                linear-gradient(135deg,
                    #16a34a,
                    #059669);

            font-size: 24px;
        }

        .station-card small {
            color: #89968e;
            font-size: 11px;
        }

        .station-card h5 {
            margin: 3px 0 0;

            color: #183d26;
            font-size: 16px;
            font-weight: 800;
        }


        /* =========================================
            MAP
            ========================================= */

        .map-card {
            overflow: hidden;
        }

        .map-header {

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 20px;
        }

        .map-header h5 {

            margin: 0;

            color: #173b25;

            font-size: 17px;
            font-weight: 800;
        }

        .map-header h5 i {
            color: #16a34a;
        }

        .map-header span {

            display: block;

            margin-top: 3px;

            color: #89968e;

            font-size: 11px;
        }

        .location-live {

            display: inline-flex !important;
            align-items: center;
            gap: 5px;

            padding: 6px 10px;

            border-radius: 20px;

            color: #15803d !important;
            background: #dcfce7;

            font-size: 10px !important;
        }

        #deliveryMap {

            width: 100%;
            height: 350px;

            z-index: 1;
        }

        .coordinates {

            display: flex;

            gap: 10px;

            padding: 14px;

            background: #f8faf9;
        }

        .coordinates div {

            flex: 1;

            display: flex;
            align-items: center;
            gap: 5px;

            color: #64748b;

            font-size: 11px;

            overflow: hidden;
        }

        .coordinates i {
            color: #16a34a;
        }


        /* =========================================
            SUMMARY
            ========================================= */

        .summary-card {
            padding: 22px;
        }

        .summary-card h5 {

            display: flex;
            align-items: center;
            gap: 8px;

            margin: 0 0 15px;

            color: #173b25;

            font-size: 17px;
            font-weight: 800;
        }

        .summary-card h5 i {
            color: #16a34a;
        }

        .summary-row {

            display: flex;
            justify-content: space-between;
            gap: 15px;

            padding: 12px 0;

            border-bottom: 1px dashed #dce7df;
        }

        .summary-row:last-child {
            border-bottom: none;
        }

        .summary-row span {
            color: #7a897f;
            font-size: 12px;
        }

        .summary-row strong {
            color: #294033;
            font-size: 12px;
            text-align: right;
        }


        /* =========================================
            ANIMATION
            ========================================= */

        .animate-card {

            animation:
                cardFadeUp .6s ease both;
        }

        .delay-1 {
            animation-delay: .12s;
        }

        .delay-2 {
            animation-delay: .24s;
        }

        @keyframes cardFadeUp {

            from {
                opacity: 0;
                transform: translateY(25px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        /* =========================================
            RESPONSIVE
            ========================================= */

        @media (max-width: 991px) {

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .status-box {
                padding-bottom: 0;
            }

        }

        @media (max-width: 576px) {

            .buyer-order-page {
                padding-top: 15px;
            }

            .page-title {
                font-size: 22px;
            }

            .title-icon {
                width: 42px;
                height: 42px;
            }

            .page-subtitle {
                margin-left: 54px;
            }

            .detail-card {
                padding: 18px;
            }

            #deliveryMap {
                height: 280px;
            }

        }
    </style>
@endsection
@section('content')
    <div class="buyer-order-page">

        {{-- ================= HEADER ================= --}}
        <div class="container-fluid px-3 px-md-4">

            <div class="page-header mb-4">

                <div>
                    <a href="{{ route('broker#buyerOrderList', [
                        'user_id' => $user_id,
                        'broker_id' => $broker_id,
                    ]) }}"
                        class="back-btn">

                        <i class="ti ti-arrow-left"></i>
                        အော်ဒါစာရင်းသို့ ပြန်သွားရန်

                    </a>

                    <h2 class="page-title mt-3">
                        <span class="title-icon">
                            <i class="ti ti-file-description"></i>
                        </span>

                        Buyer Order အသေးစိတ်
                    </h2>

                    <p class="page-subtitle">
                        Buyer မှ တင်ထားသော အော်ဒါအချက်အလက်များ
                    </p>
                </div>

                {{-- Status --}}
                <div class="status-box">

                    @php
                        $status = strtolower($buyerOrder->status ?? 'pending');
                    @endphp

                    @if ($status == 'pending')
                        <span class="status-badge pending">
                            <span class="status-dot"></span>
                            အသစ်တင်ထား
                        </span>
                    @elseif ($status == 'approved')
                        <span class="status-badge approved">
                            <span class="status-dot"></span>
                            လက်ခံပြီး
                        </span>
                    @elseif ($status == 'rejected')
                        <span class="status-badge rejected">
                            <span class="status-dot"></span>
                            ငြင်ပယ်ပြီး
                        </span>
                    @else
                        <span class="status-badge default">
                            <span class="status-dot"></span>
                            {{ $buyerOrder->status }}
                        </span>
                    @endif

                </div>

            </div>


            {{-- ================= MAIN CONTENT ================= --}}
            <div class="row g-4">

                {{-- ================= LEFT SIDE ================= --}}
                <div class="col-xl-8">

                    {{-- Buyer Information --}}
                    <div class="detail-card animate-card">

                        <div class="card-heading">

                            <div class="heading-icon buyer-icon">
                                <i class="ti ti-user"></i>
                            </div>

                            <div>
                                <h5>ကုမ္ပဏီ အချက်အလက်</h5>
                                <span>ကုမ္ပဏီ၏ အခြေခံအချက်အလက်များ</span>
                            </div>

                        </div>


                        <div class="row g-3">

                            <div class="col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="ti ti-building-store"></i>
                                    </div>

                                    <div>
                                        <small>ကုမ္ပဏီ အမည်</small>

                                        <strong>
                                            {{ $buyerOrder->business_name ?? '-' }}
                                        </strong>
                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="ti ti-license"></i>
                                    </div>

                                    <div>
                                        <small>လိုင်စင်နံပါတ်</small>

                                        <strong>
                                            {{ $buyerOrder->license_no ?? '-' }}
                                        </strong>
                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="ti ti-phone"></i>
                                    </div>

                                    <div>
                                        <small>ဖုန်းနံပါတ်</small>

                                        <strong>
                                            {{ enToMmNumber($buyerOrder->phone) ?? '-' }}
                                        </strong>
                                    </div>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="info-item">

                                    <div class="info-icon">
                                        <i class="ti ti-map-pin"></i>
                                    </div>

                                    <div>
                                        <small>တည်နေရာ</small>

                                        <strong>
                                            {{ $buyerOrder->buyer_township ?? '-' }},
                                            {{ $buyerOrder->buyer_state_region ?? '-' }}
                                        </strong>
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Order Information --}}
                    <div class="detail-card animate-card delay-1">

                        <div class="card-heading">

                            <div class="heading-icon crop-icon">
                                <i class="ti ti-plant-2"></i>
                            </div>

                            <div>
                                <h5>အော်ဒါအချက်အလက်</h5>
                                <span>ဝယ်ယူလိုသော သီးနှံအချက်အလက်</span>
                            </div>

                        </div>


                        <div class="row g-3">

                            {{-- Crop --}}
                            <div class="col-md-6">

                                <div class="order-info-box">

                                    <span class="label">
                                        <i class="ti ti-leaf"></i>
                                        သီးနှံ
                                    </span>

                                    <h4>
                                        {{ $buyerOrder->crop_name ?? '-' }}
                                    </h4>

                                </div>

                            </div>


                            {{-- Quantity --}}
                            <div class="col-md-6">

                                <div class="order-info-box">

                                    <span class="label">
                                        <i class="ti ti-scale"></i>
                                        လိုအပ်သော ပမာဏ
                                    </span>

                                    <h4>
                                        {{ $buyerOrder->quantity_required ?? '-' }}
                                        <small>
                                            {{-- {{ $buyerOrder->unit ?? '' }} --}}
                                            @if ($buyerOrder->unit == 'basket')
                                                တင်း
                                            @elseif ($buyerOrder->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($buyerOrder->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($buyerOrder->unit == 'ton')
                                                တန်
                                            @else
                                                {{ $buyerOrder->unit }}
                                            @endif
                                        </small>
                                    </h4>

                                </div>

                            </div>


                            {{-- Expected Price --}}
                            <div class="col-md-6">

                                <div class="order-info-box">

                                    <span class="label">
                                        <i class="ti ti-currency-dollar"></i>
                                        မျှော်မှန်းဈေးနှုန်း
                                    </span>

                                    <h4>
                                        {{ $buyerOrder->expected_price_range ?? '-' }}
                                        <small>ကျပ်</small>
                                    </h4>

                                </div>

                            </div>


                            {{-- Needed Date --}}
                            <div class="col-md-6">

                                <div class="order-info-box">

                                    <span class="label">
                                        <i class="ti ti-calendar"></i>
                                        လိုအပ်သည့်ရက်
                                    </span>

                                    <h4>
                                        {{ enToMmNumber($buyerOrder->needed_by_date) ?? '-' }}
                                    </h4>

                                </div>

                            </div>

                        </div>


                        {{-- Quality Requirement --}}
                        <div class="quality-box mt-4">

                            <div class="quality-title">

                                <i class="ti ti-award"></i>

                                <span>
                                    အရည်အသွေးလိုအပ်ချက်
                                </span>

                            </div>

                            <p>
                                {{ $buyerOrder->quality_requirement ?? 'သတ်မှတ်ထားခြင်းမရှိပါ။' }}
                            </p>

                        </div>

                    </div>


                    {{-- Delivery Location --}}
                    <div class="detail-card animate-card delay-2">

                        <div class="card-heading">

                            <div class="heading-icon location-icon">
                                <i class="ti ti-map-pin"></i>
                            </div>

                            <div>
                                <h5>ပို့ဆောင်ရမည့်နေရာ</h5>
                                <span>Buyer မှ သတ်မှတ်ထားသော Delivery Location</span>
                            </div>

                        </div>


                        <div class="location-detail">

                            <div class="location-row">

                                <i class="ti ti-map-2"></i>

                                <div>
                                    <small>လိပ်စာ</small>

                                    <strong>
                                        {{ $buyerOrder->address ?? '-' }}
                                    </strong>
                                </div>

                            </div>


                            <div class="location-row">

                                <i class="ti ti-building"></i>

                                <div>
                                    <small>မြို့နယ်</small>

                                    <strong>
                                        {{ $buyerOrder->township ?? '-' }}
                                    </strong>
                                </div>

                            </div>


                            <div class="location-row">

                                <i class="ti ti-map-pin-2"></i>

                                <div>
                                    <small>တိုင်းဒေသကြီး / ပြည်နယ်</small>

                                    <strong>
                                        {{ $buyerOrder->state_region ?? '-' }}
                                    </strong>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ================= RIGHT SIDE ================= --}}
                <div class="col-xl-4">

                    {{-- Broker --}}
                    <div class="station-card animate-card">

                        <div class="station-icon">
                            <i class="ti ti-building-warehouse"></i>
                        </div>

                        <div>

                            <small>Buying Station</small>

                            <h5>
                                {{ $buyerOrder->broker_name ?? '-' }}
                            </h5>

                        </div>

                    </div>


                    {{-- Map --}}
                    <div class="map-card animate-card delay-1">

                        <div class="map-header">

                            <div>

                                <h5>
                                    <i class="ti ti-map"></i>
                                    Delivery Map
                                </h5>

                                <span>
                                    ပို့ဆောင်ရမည့်နေရာ
                                </span>

                            </div>

                            <span class="location-live">
                                <i class="ti ti-current-location"></i>
                                Location
                            </span>

                        </div>


                        <div id="deliveryMap"></div>


                        <div class="coordinates">

                            <div>
                                <i class="ti ti-map-pin"></i>

                                <span>
                                    {{ $buyerOrder->latitude ?? '-' }}
                                </span>
                            </div>

                            <div>
                                <i class="ti ti-map-pin"></i>

                                <span>
                                    {{ $buyerOrder->longitude ?? '-' }}
                                </span>
                            </div>

                        </div>

                    </div>


                    {{-- Order Summary --}}
                    <div class="summary-card animate-card delay-2">

                        <h5>
                            <i class="ti ti-list-details"></i>
                            Order Summary
                        </h5>


                        <div class="summary-row">

                            <span>Order ID</span>

                            <strong>
                                #{{ $buyerOrder->buyer_order_id }}
                            </strong>

                        </div>


                        <div class="summary-row">

                            <span>သီးနှံ</span>

                            <strong>
                                {{ $buyerOrder->crop_name ?? '-' }}
                            </strong>

                        </div>


                        <div class="summary-row">

                            <span>ပမာဏ</span>

                            <strong>
                                {{ $buyerOrder->quantity_required ?? '-' }}
                                {{-- {{ $buyerOrder->unit ?? '' }} --}}
                                @if ($buyerOrder->unit == 'basket')
                                    တင်း
                                @elseif ($buyerOrder->unit == 'viss')
                                    ပိဿာ
                                @elseif ($buyerOrder->unit == 'kg')
                                    ကီလိုဂရမ်
                                @elseif ($buyerOrder->unit == 'ton')
                                    တန်
                                @else
                                    {{ $buyerOrder->unit }}
                                @endif
                            </strong>

                        </div>


                        <div class="summary-row">

                            <span>လိုအပ်သည့်ရက်</span>

                            <strong>
                                {{ $buyerOrder->needed_by_date
                                    ? \Carbon\Carbon::parse($buyerOrder->needed_by_date)->format('d-m-Y')
                                    : '-' }}
                            </strong>

                        </div>


                        <div class="summary-row">

                            <span>Order Date</span>

                            <strong>
                                {{ $buyerOrder->created_at
                                ? \Carbon\Carbon::parse($buyerOrder->created_at)->format('d-m-Y H:i')
                                : '-' }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ================= LEAFLET ================= --}}
    {{-- <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script> --}}
@endsection
@section('MapJS')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            let latitude = parseFloat(
                "{{ $buyerOrder->latitude ?? 0 }}"
            );

            let longitude = parseFloat(
                "{{ $buyerOrder->longitude ?? 0 }}"
            );


            // Default Myanmar center
            if (
                isNaN(latitude) ||
                isNaN(longitude) ||
                latitude === 0 ||
                longitude === 0
            ) {

                latitude = 21.9162;
                longitude = 95.9560;

            }


            // Create Map
            let map = L.map('deliveryMap', {
                zoomControl: true,
                scrollWheelZoom: false
            }).setView(
                [latitude, longitude],
                15
            );


            // OpenStreetMap
            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(map);


            // Custom marker
            let marker = L.marker(
                [latitude, longitude]
            ).addTo(map);


            // Popup automatically open
            marker.bindPopup(`
        <div class="map-popup">
            <strong>Delivery Location</strong>
            <br>
            {{ $buyerOrder->township ?? '' }},
            {{ $buyerOrder->state_region ?? '' }}
        </div>
        `).openPopup();


            // Circle around location
            L.circle(
                [latitude, longitude], {
                    radius: 250
                }
            ).addTo(map);


            // Fix map size after page animation
            setTimeout(function() {

                map.invalidateSize();

            }, 500);

        });
    </script>
@endsection
