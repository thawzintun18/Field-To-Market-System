@extends('admin.layout.main')

@section('css')
    <style>
        /* =========================================================
       BUYER ORDER DETAIL
       AGRICULTURE GREEN THEME
    ========================================================= */

        .buyer-order-detail-page {
            padding: 25px 20px 50px;
            animation: orderPageIn .55s ease;
            background: #f6faf7;
        }


        /* =========================================================
       PAGE ANIMATION
    ========================================================= */

        @keyframes orderPageIn {
            from {
                opacity: 0;
                transform: translateY(18px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }


        @keyframes softFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-4px);
            }
        }


        @keyframes pulseGreen {
            0% {
                box-shadow: 0 0 0 0 rgba(22, 163, 74, .30);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(22, 163, 74, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(22, 163, 74, 0);
            }
        }


        /* =========================================================
       BREADCRUMB
    ========================================================= */

        .order-detail-breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;

            margin-bottom: 20px;

            color: #8a9a8f;

            font-size: 14px;
        }


        .order-detail-breadcrumb a {
            color: #5f7566;
            text-decoration: none;

            transition: .25s ease;
        }


        .order-detail-breadcrumb a:hover {
            color: #15803d;
        }


        .order-detail-breadcrumb i {
            font-size: 16px;
        }


        /* =========================================================
       ORDER HEADER
    ========================================================= */

        .order-command-header {

            position: relative;

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 28px 32px;

            overflow: hidden;

            border-radius: 24px;

            color: #fff;

            background:
                linear-gradient(120deg,
                    #14532d 0%,
                    #166534 45%,
                    #15803d 75%,
                    #16a34a 100%);

            box-shadow:
                0 18px 40px rgba(21, 128, 61, .20);
        }


        .order-command-header::before {

            content: "";

            position: absolute;

            width: 260px;
            height: 260px;

            right: -80px;
            top: -140px;

            border-radius: 50%;

            background:
                rgba(255, 255, 255, .08);
        }


        .order-command-header::after {

            content: "";

            position: absolute;

            width: 170px;
            height: 170px;

            left: 40%;

            bottom: -140px;

            border-radius: 50%;

            background:
                rgba(134, 239, 172, .10);
        }


        .command-left {

            position: relative;
            z-index: 2;

            display: flex;
            align-items: center;

            gap: 18px;
        }


        .command-icon {

            width: 68px;
            height: 68px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 19px;

            background:
                rgba(255, 255, 255, .13);

            border:
                1px solid rgba(255, 255, 255, .18);

            backdrop-filter: blur(8px);

            font-size: 30px;

            animation: softFloat 3s ease-in-out infinite;
        }


        .command-left span {

            display: block;

            margin-bottom: 5px;

            color: #bbf7d0;

            font-size: 12px;

            font-weight: 800;

            letter-spacing: 1.8px;
        }


        .command-left h3 {

            margin: 0;

            color: #fff;

            font-size: 26px;

            font-weight: 800;
        }


        .command-left p {

            margin: 7px 0 0;

            color: rgba(255, 255, 255, .72);

            font-size: 13px;
        }


        .command-left p i {
            margin-right: 4px;
        }


        /* =========================================================
       STATUS
    ========================================================= */

        .command-right {

            position: relative;
            z-index: 3;
        }


        .order-status-badge {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            padding: 11px 17px;

            border-radius: 50px;

            font-size: 13px;

            font-weight: 700;

            backdrop-filter: blur(10px);

            transition: .3s ease;
        }


        .order-status-badge:hover {
            transform: translateY(-2px);
        }


        .order-status-pending {

            color: #fef3c7;

            background:
                rgba(217, 119, 6, .20);

            border:
                1px solid rgba(253, 230, 138, .30);
        }


        .order-status-approved,
        .order-status-completed {

            color: #dcfce7;

            background:
                rgba(22, 163, 74, .25);

            border:
                1px solid rgba(187, 247, 208, .30);
        }


        .order-status-processing {

            color: #dbeafe;

            background:
                rgba(37, 99, 235, .20);

            border:
                1px solid rgba(191, 219, 254, .30);
        }


        .order-status-rejected {

            color: #fee2e2;

            background:
                rgba(220, 38, 38, .20);

            border:
                1px solid rgba(254, 202, 202, .30);
        }


        /* =========================================================
       GENERAL CARDS
    ========================================================= */

        .order-core-card,
        .delivery-location-card {

            padding: 28px;

            border-radius: 22px;

            background: #fff;

            border:
                1px solid #e1ebe4;

            box-shadow:
                0 8px 25px rgba(30, 70, 45, .06);

            transition:
                transform .3s ease,
                box-shadow .3s ease;
        }


        .order-core-card:hover,
        .delivery-location-card:hover {

            transform: translateY(-3px);

            box-shadow:
                0 16px 35px rgba(30, 70, 45, .10);
        }


        /* =========================================================
       CARD HEADERS
    ========================================================= */

        .core-card-title,
        .delivery-card-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 22px;
        }


        .core-card-title span,
        .delivery-card-header span {

            display: block;

            margin-bottom: 5px;

            color: #6b8a75;

            font-size: 11px;

            font-weight: 800;

            letter-spacing: 1.4px;
        }


        .core-card-title h5,
        .delivery-card-header h5 {

            margin: 0;

            color: #26382c;

            font-size: 19px;

            font-weight: 800;
        }


        .core-title-number {

            padding: 8px 13px;

            border-radius: 10px;

            color: #166534;

            background: #dcfce7;

            font-size: 12px;

            font-weight: 800;
        }


        /* =========================================================
       CROP HIGHLIGHT
    ========================================================= */

        .crop-highlight {

            display: flex;

            align-items: center;

            gap: 16px;

            padding: 18px;

            border-radius: 17px;

            background:
                linear-gradient(120deg,
                    #f0fdf4,
                    #ecfdf5);

            border:
                1px solid #d1fae5;

            transition: .3s ease;
        }


        .crop-highlight:hover {

            transform: translateX(4px);

            border-color: #86efac;

            box-shadow:
                0 8px 20px rgba(22, 163, 74, .08);
        }


        .crop-symbol {

            width: 55px;
            height: 55px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 16px;

            color: #15803d;

            background: #fff;

            box-shadow:
                0 6px 16px rgba(22, 163, 74, .10);

            font-size: 26px;
        }


        .crop-highlight small {

            display: block;

            margin-bottom: 3px;

            color: #6b8a75;

            font-size: 11px;
        }


        .crop-highlight h4 {

            margin: 0;

            color: #1f3b27;

            font-size: 21px;

            font-weight: 800;
        }


        /* =========================================================
       ORDER VALUES
    ========================================================= */

        .order-values-grid {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 13px;

            margin-top: 15px;
        }


        .order-value-box {

            display: flex;

            align-items: center;

            gap: 13px;

            padding: 17px;

            border-radius: 16px;

            background: #fbfdfb;

            border:
                1px solid #e7efe9;

            transition:
                transform .3s ease,
                box-shadow .3s ease,
                border-color .3s ease;
        }


        .order-value-box:hover {

            transform: translateY(-4px);

            border-color: #bbf7d0;

            background: #fff;

            box-shadow:
                0 10px 25px rgba(22, 163, 74, .08);
        }


        .value-icon {

            width: 45px;
            height: 45px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 13px;

            font-size: 21px;
        }


        /* Agriculture Green shades */

        .value-icon.quantity {

            color: #15803d;

            background: #dcfce7;
        }


        .value-icon.price {

            color: #a16207;

            background: #fef9c3;
        }


        .value-icon.quality {

            color: #047857;

            background: #d1fae5;
        }


        .value-icon.date {

            color: #0f766e;

            background: #ccfbf1;
        }


        .order-value-box small {

            display: block;

            margin-bottom: 4px;

            color: #708579;

            font-size: 11px;
        }


        .order-value-box strong {

            display: block;

            color: #26382c;

            font-size: 16px;

            font-weight: 800;
        }


        .order-value-box em {

            color: #789083;

            font-size: 11px;

            font-style: normal;

            font-weight: 500;
        }


        /* =========================================================
       QUALITY NOTE
    ========================================================= */

        .quality-note {

            display: flex;

            gap: 13px;

            margin-top: 15px;

            padding: 16px;

            border-radius: 15px;

            background: #f0fdf4;

            border:
                1px solid #d1fae5;
        }


        .quality-note-icon {

            color: #15803d;

            font-size: 21px;
        }


        .quality-note small {

            display: block;

            margin-bottom: 4px;

            color: #5f806a;

            font-size: 10px;

            font-weight: 800;

            letter-spacing: .8px;
        }


        .quality-note p {

            margin: 0;

            color: #405548;

            font-size: 13px;

            line-height: 1.6;
        }


        /* =========================================================
       DELIVERY LOCATION
    ========================================================= */

        .delivery-icon {

            width: 45px;
            height: 45px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 13px;

            color: #15803d;

            background: #dcfce7;

            font-size: 21px;
        }


        .destination-address {

            display: flex;

            gap: 13px;

            padding: 16px;

            border-radius: 15px;

            background: #f8fbf9;

            border:
                1px solid #e4eee7;
        }


        .destination-pin {

            width: 42px;
            height: 42px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 12px;

            color: #15803d;

            background: #dcfce7;

            font-size: 20px;
        }


        .destination-address small {

            display: block;

            margin-bottom: 4px;

            color: #6b8572;

            font-size: 11px;
        }


        .destination-address p {

            margin: 0 0 4px;

            color: #344a3b;

            font-size: 13px;

            line-height: 1.6;
        }


        .destination-address span {

            color: #718578;

            font-size: 12px;
        }


        /* =========================================================
       MAP
    ========================================================= */

        .order-map-wrapper {

            position: relative;

            height: 330px;

            overflow: hidden;

            margin-top: 15px;

            border-radius: 18px;

            border:
                1px solid #dce8df;

            box-shadow:
                0 8px 20px rgba(30, 70, 45, .06);
        }


        #orderMap {

            width: 100%;

            height: 100%;
        }


        .map-top-label {

            position: absolute;

            z-index: 999;

            top: 15px;

            left: 15px;

            display: flex;

            align-items: center;

            gap: 6px;

            padding: 9px 13px;

            border-radius: 11px;

            color: #245334;

            background:
                rgba(255, 255, 255, .94);

            box-shadow:
                0 6px 18px rgba(20, 60, 35, .13);

            font-size: 11px;

            font-weight: 800;

            backdrop-filter: blur(8px);
        }


        .map-top-label i {

            color: #dc2626;

            font-size: 15px;
        }


        /* =========================================================
       COORDINATES
    ========================================================= */

        .coordinate-strip {

            display: flex;

            align-items: center;

            justify-content: space-around;

            margin-top: 12px;

            padding: 15px;

            border-radius: 14px;

            color: #fff;

            background:
                linear-gradient(120deg,
                    #1f3b29,
                    #274c35);
        }


        .coordinate-strip small {

            display: block;

            margin-bottom: 4px;

            color: #a7c4af;

            font-size: 9px;

            letter-spacing: 1px;
        }


        .coordinate-strip strong {

            display: block;

            color: #e8f5eb;

            font-size: 12px;
        }


        .coordinate-line {

            width: 1px;

            height: 32px;

            background: #4b6b55;
        }


        /* =========================================================
       PERSON CARDS
    ========================================================= */

        .person-card {

            padding: 22px;

            margin-bottom: 16px;

            border-radius: 20px;

            background: #fff;

            border:
                1px solid #e2ebe5;

            box-shadow:
                0 8px 25px rgba(30, 70, 45, .05);

            transition:
                transform .3s ease,
                box-shadow .3s ease;
        }


        .person-card:hover {

            transform: translateY(-5px);

            box-shadow:
                0 16px 32px rgba(30, 70, 45, .10);
        }


        .person-card-top {

            display: flex;

            align-items: center;

            gap: 13px;
        }


        .person-avatar {

            width: 50px;
            height: 50px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 15px;

            font-size: 22px;
        }


        .buyer-avatar {

            color: #15803d;

            background: #dcfce7;
        }


        .broker-avatar {

            color: #166534;

            background: #d1fae5;
        }


        .person-card-top span {

            display: block;

            margin-bottom: 3px;

            color: #779080;

            font-size: 10px;

            letter-spacing: 1px;

            font-weight: 800;
        }


        .person-card-top h5 {

            margin: 0;

            color: #26382c;

            font-size: 17px;

            font-weight: 800;
        }


        /* =========================================================
       BUSINESS
    ========================================================= */

        .person-business {

            display: flex;

            align-items: center;

            gap: 12px;

            margin-top: 17px;

            padding: 14px;

            border-radius: 14px;

            background: #f6faf7;

            border:
                1px solid #e5eee8;
        }


        .business-symbol {

            width: 40px;
            height: 40px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 11px;

            color: #15803d;

            background: #dcfce7;

            font-size: 18px;
        }


        .person-business small {

            display: block;

            margin-bottom: 3px;

            color: #7a9080;

            font-size: 10px;
        }


        .person-business strong {

            display: block;

            color: #344a3b;

            font-size: 13px;

            font-weight: 800;
        }


        /* =========================================================
       PERSON INFO
    ========================================================= */

        .person-info-list {

            margin-top: 13px;
        }


        .person-info-list>div {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 10px 0;

            border-bottom:
                1px dashed #dfe9e2;
        }


        .person-info-list>div:last-child {

            border-bottom: none;
        }


        .person-info-list i {

            color: #4f7d5b;

            font-size: 17px;
        }


        .person-info-list span {

            color: #5c6f63;

            font-size: 12px;

            line-height: 1.4;

            word-break: break-word;
        }


        /* =========================================================
       ACCOUNT LINK
    ========================================================= */

        .person-detail-link {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-top: 12px;

            padding: 11px 13px;

            border-radius: 11px;

            color: #15803d;

            background: #ecfdf3;

            border:
                1px solid #d1fae5;

            text-decoration: none;

            font-size: 11px;

            font-weight: 800;

            transition: .3s ease;
        }


        .person-detail-link:hover {

            color: #fff;

            background: #15803d;

            border-color: #15803d;

            transform: translateX(3px);
        }


        .person-detail-link i {

            font-size: 16px;
        }


        /* =========================================================
       NEEDED DATE
    ========================================================= */

        .needed-date-card {

            position: relative;

            display: flex;

            align-items: center;

            gap: 14px;

            overflow: hidden;

            padding: 20px;

            border-radius: 19px;

            color: #fff;

            background:
                linear-gradient(135deg,
                    #166534,
                    #15803d,
                    #16a34a);

            box-shadow:
                0 12px 28px rgba(22, 101, 52, .18);

            transition: .3s ease;
        }


        .needed-date-card:hover {

            transform: translateY(-4px);

            box-shadow:
                0 18px 35px rgba(22, 101, 52, .23);
        }


        .needed-date-card::after {

            content: "";

            position: absolute;

            width: 120px;
            height: 120px;

            right: -45px;
            bottom: -65px;

            border-radius: 50%;

            background:
                rgba(255, 255, 255, .08);
        }


        .needed-date-icon {

            position: relative;
            z-index: 2;

            width: 52px;
            height: 52px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 15px;

            background:
                rgba(255, 255, 255, .13);

            font-size: 24px;
        }


        .needed-date-card span {

            position: relative;
            z-index: 2;

            display: block;

            margin-bottom: 3px;

            color: #bbf7d0;

            font-size: 10px;

            letter-spacing: 1px;

            font-weight: 800;
        }


        .needed-date-card strong {

            position: relative;
            z-index: 2;

            display: block;

            font-size: 25px;

            font-weight: 800;
        }


        .needed-date-card strong small {

            margin-left: 5px;

            color: rgba(255, 255, 255, .72);

            font-size: 12px;

            font-weight: 500;
        }


        /* =========================================================
       LEAFLET
    ========================================================= */

        .leaflet-container {

            font-family:
                "Inter",
                "Noto Sans Myanmar",
                sans-serif;
        }


        .leaflet-control-zoom {

            border: none !important;

            box-shadow:
                0 6px 15px rgba(20, 60, 35, .15) !important;
        }


        .leaflet-control-zoom a {

            color: #245334 !important;

            background: #fff !important;

            border: none !important;
        }


        .leaflet-control-zoom a:hover {

            color: #15803d !important;

            background: #ecfdf3 !important;
        }


        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 991px) {

            .buyer-order-detail-page {
                padding: 20px 15px 40px;
            }


            .order-command-header {

                align-items: flex-start;

                flex-direction: column;

                gap: 18px;

                padding: 24px;
            }


            .command-right {
                width: 100%;
            }


            .order-status-badge {
                font-size: 12px;
            }

        }


        @media (max-width: 767px) {

            .order-values-grid {

                grid-template-columns: 1fr;
            }


            .order-command-header {
                border-radius: 18px;
            }


            .command-left h3 {
                font-size: 21px;
            }


            .command-left span {
                font-size: 10px;
            }


            .order-core-card,
            .delivery-location-card {

                padding: 20px;

                border-radius: 18px;
            }


            .order-map-wrapper {

                height: 280px;
            }

        }


        @media (max-width: 575px) {

            .buyer-order-detail-page {
                padding: 15px 10px 30px;
            }


            .command-icon {

                width: 54px;
                height: 54px;

                font-size: 24px;
            }


            .command-left {
                gap: 12px;
            }


            .command-left h3 {
                font-size: 18px;
            }


            .command-left p {
                font-size: 11px;
            }


            .core-card-title h5,
            .delivery-card-header h5 {
                font-size: 16px;
            }


            .crop-highlight h4 {
                font-size: 18px;
            }


            .order-map-wrapper {
                height: 240px;
            }


            .coordinate-strip {
                gap: 10px;
            }


            .coordinate-strip strong {
                font-size: 10px;
            }

        }
    </style>
@endsection
@section('content')
    <div class="container-fluid buyer-order-detail-page">

        {{-- =====================================================
        TOP NAVIGATION
    ====================================================== --}}

        <div class="order-detail-breadcrumb">

            <a href="{{ route('admin#adminDashboard') }}">
                <i class="ti ti-home"></i>
            </a>

            <i class="ti ti-chevron-right"></i>

            <a href="{{ route('buyer#orderList', $order->buyer_id ) }}">
                ဝယ်ယူအော်ဒါများ
            </a>

            <i class="ti ti-chevron-right"></i>

            <span>
                အော်ဒါ #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
            </span>

        </div>


        {{-- =====================================================
        ORDER HEADER
    ====================================================== --}}

        @php

            $status = strtolower($order->status ?? 'pending');

            $statusData = [
                'pending' => [
                    'label' => 'စောင့်ဆိုင်းနေသည်',
                    'icon' => 'ti-clock',
                    'class' => 'order-status-pending',
                ],

                'approved' => [
                    'label' => 'အတည်ပြုထားသည်',
                    'icon' => 'ti-circle-check',
                    'class' => 'order-status-approved',
                ],

                'accepted' => [
                    'label' => 'လက်ခံထားသည်',
                    'icon' => 'ti-circle-check',
                    'class' => 'order-status-approved',
                ],

                'processing' => [
                    'label' => 'လုပ်ဆောင်နေသည်',
                    'icon' => 'ti-loader',
                    'class' => 'order-status-processing',
                ],

                'completed' => [
                    'label' => 'ပြီးစီးပြီ',
                    'icon' => 'ti-check',
                    'class' => 'order-status-completed',
                ],

                'delivered' => [
                    'label' => 'ပို့ဆောင်ပြီး',
                    'icon' => 'ti-truck',
                    'class' => 'order-status-completed',
                ],

                'rejected' => [
                    'label' => 'ပယ်ချထားသည်',
                    'icon' => 'ti-x',
                    'class' => 'order-status-rejected',
                ],
            ];

            $currentStatus = $statusData[$status] ?? $statusData['pending'];

        @endphp


        <div class="order-command-header">

            <div class="command-left">

                <div class="command-icon">

                    <i class="ti ti-file-invoice"></i>

                </div>

                <div>

                    <span>
                        BUYER ORDER REQUEST
                    </span>

                    <h3>
                        Order
                        #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                    </h3>

                    <p>
                        <i class="ti ti-calendar"></i>

                        {{ \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') }}

                    </p>

                </div>

            </div>


            <div class="command-right">

                <div class="order-status-badge
                {{ $currentStatus['class'] }}">

                    <i class="ti {{ $currentStatus['icon'] }}"></i>

                    {{ $currentStatus['label'] }}

                </div>

            </div>

        </div>



        {{-- =====================================================
        MAIN ORDER SUMMARY
    ====================================================== --}}

        <div class="row g-4 mt-1">


            {{-- =================================================
            LEFT : ORDER CORE
        ================================================== --}}

            <div class="col-xl-8">

                <div class="order-core-card">

                    <div class="core-card-title">

                        <div>

                            <span>
                                ORDER REQUIREMENTS
                            </span>

                            <h5>
                                ဝယ်ယူရန်လိုအပ်ချက်
                            </h5>

                        </div>

                        <div class="core-title-number">
                            #{{ $order->id }}
                        </div>

                    </div>


                    {{-- ================= CROP ================= --}}

                    <div class="crop-highlight">

                        <div class="crop-symbol">

                            <i class="ti ti-plant-2"></i>

                        </div>

                        <div>

                            <small>
                                သီးနှံ
                            </small>

                            <h4>
                                {{ $order->crop_name ?? '-' }}
                            </h4>

                        </div>

                    </div>


                    {{-- ================= VALUES ================= --}}

                    <div class="order-values-grid">

                        {{-- Quantity --}}

                        <div class="order-value-box">

                            <div class="value-icon quantity">
                                <i class="ti ti-weight"></i>
                            </div>

                            <div>

                                <small>
                                    လိုအပ်သောပမာဏ
                                </small>

                                <strong>

                                    {{ number_format($order->quantity_required ?? 0, 2) }}

                                    <em>
                                        {{ $order->unit ?? '' }}
                                    </em>

                                </strong>

                            </div>

                        </div>


                        {{-- Price --}}

                        <div class="order-value-box">

                            <div class="value-icon price">
                                <i class="ti ti-currency-dollar"></i>
                            </div>

                            <div>

                                <small>
                                    မျှော်မှန်းဈေးနှုန်း
                                </small>

                                <strong>

                                    {{ number_format($order->expected_price_range ?? 0, 2) }}

                                    <em>
                                        ကျပ်
                                    </em>

                                </strong>

                            </div>

                        </div>


                        {{-- Quality --}}

                        <div class="order-value-box">

                            <div class="value-icon quality">
                                <i class="ti ti-award"></i>
                            </div>

                            <div>

                                <small>
                                    အရည်အသွေးလိုအပ်ချက်
                                </small>

                                <strong>

                                    {{ $order->quality_requirement ?? '-' }}

                                </strong>

                            </div>

                        </div>


                        {{-- Needed Date --}}

                        <div class="order-value-box">

                            <div class="value-icon date">
                                <i class="ti ti-calendar-event"></i>
                            </div>

                            <div>

                                <small>
                                    လိုအပ်သည့်ရက်
                                </small>

                                <strong>

                                    @if ($order->needed_by_date)
                                        {{ \Carbon\Carbon::parse($order->needed_by_date)->format('d M Y') }}
                                    @else
                                        -
                                    @endif

                                </strong>

                            </div>

                        </div>

                    </div>


                    {{-- ================= QUALITY NOTE ================= --}}

                    <div class="quality-note">

                        <div class="quality-note-icon">

                            <i class="ti ti-info-circle"></i>

                        </div>

                        <div>

                            <small>
                                QUALITY REQUIREMENT
                            </small>

                            <p>
                                {{ $order->quality_requirement ?? 'အထူးလိုအပ်ချက် မရှိပါ' }}
                            </p>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                DELIVERY LOCATION
            ================================================== --}}

                <div class="delivery-location-card mt-4">

                    <div class="delivery-card-header">

                        <div>

                            <span>
                                DELIVERY DESTINATION
                            </span>

                            <h5>
                                ပို့ဆောင်ရမည့်နေရာ
                            </h5>

                        </div>

                        <div class="delivery-icon">
                            <i class="ti ti-map-2"></i>
                        </div>

                    </div>


                    {{-- Address --}}

                    <div class="destination-address">

                        <div class="destination-pin">

                            <i class="ti ti-map-pin"></i>

                        </div>

                        <div>

                            <small>
                                လိပ်စာ
                            </small>

                            <p>
                                {{ $order->address ?? '-' }}
                            </p>

                            <span>

                                {{ $order->township ?? '-' }},
                                {{ $order->state_region ?? '-' }}

                            </span>

                        </div>

                    </div>


                    {{-- Map --}}

                    <div class="order-map-wrapper">

                        <div id="orderMap"></div>

                        <div class="map-top-label">

                            <i class="ti ti-location"></i>

                            Delivery Location

                        </div>

                    </div>


                    {{-- Coordinates --}}

                    <div class="coordinate-strip">

                        <div>

                            <small>
                                LATITUDE
                            </small>

                            <strong>
                                {{ $order->latitude ?? '-' }}
                            </strong>

                        </div>

                        <div class="coordinate-line"></div>

                        <div>

                            <small>
                                LONGITUDE
                            </small>

                            <strong>
                                {{ $order->longitude ?? '-' }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>



            {{-- =================================================
            RIGHT : PEOPLE
        ================================================== --}}

            <div class="col-xl-4">


                {{-- ================= BUYER ================= --}}

                <div class="person-card buyer-person-card">

                    <div class="person-card-top">

                        <div class="person-avatar buyer-avatar">

                            <i class="ti ti-user"></i>

                        </div>

                        <div>

                            <span>
                                ORDERED BY
                            </span>

                            <h5>
                                ကုမ္ပဏီ
                            </h5>

                        </div>

                    </div>


                    <div class="person-business">

                        <div class="business-symbol">
                            <i class="ti ti-building-store"></i>
                        </div>

                        <div>

                            <small>
                                လုပ်ငန်းအမည်
                            </small>

                            <strong>
                                {{ $order->business_name ?? '-' }}
                            </strong>

                        </div>

                    </div>


                    <div class="person-info-list">

                        <div>

                            <i class="ti ti-user"></i>

                            <span>
                                {{ $order->buyer_name ?? '-' }}
                            </span>

                        </div>

                        <div>

                            <i class="ti ti-mail"></i>

                            <span>
                                {{ $order->buyer_email ?? '-' }}
                            </span>

                        </div>

                        <div>

                            <i class="ti ti-phone"></i>

                            <span>
                                {{ $order->buyer_phone ?? '-' }}
                            </span>

                        </div>

                        <div>

                            <i class="ti ti-id"></i>

                            <span>
                                {{ $order->buyer_license_no ?? '-' }}
                            </span>

                        </div>

                    </div>


                    <a href="{{ route('buyer#accountDetail', $order->buyer_id) }}" class="person-detail-link">

                        ကုမ္ပဏီအကောင့်

                        <i class="ti ti-arrow-up-right"></i>

                    </a>

                </div>



                {{-- ================= BROKER ================= --}}

                <div class="person-card broker-person-card">

                    <div class="person-card-top">

                        <div class="person-avatar broker-avatar">

                            <i class="ti ti-building-store"></i>

                        </div>

                        <div>

                            <span>
                                HANDLED BY
                            </span>

                            <h5>
                                အဝယ်ဒိုင်
                            </h5>

                        </div>

                    </div>


                    <div class="person-business">

                        <div class="business-symbol">
                            <i class="ti ti-building"></i>
                        </div>

                        <div>

                            <small>
                                ဝယ်ယူရေးဒိုင်
                            </small>

                            <strong>
                                {{ $order->station_name ?? '-' }}
                            </strong>

                        </div>

                    </div>


                    <div class="person-info-list">

                        <div>

                            <i class="ti ti-user"></i>

                            <span>
                                {{ $order->broker_name ?? '-' }}
                            </span>

                        </div>

                        <div>

                            <i class="ti ti-mail"></i>

                            <span>
                                {{ $order->broker_email ?? '-' }}
                            </span>

                        </div>

                        <div>

                            <i class="ti ti-id"></i>

                            <span>
                                {{ $order->broker_license_no ?? '-' }}
                            </span>

                        </div>

                    </div>

                </div>



                {{-- ================= NEEDED DATE ================= --}}

                <div class="needed-date-card">

                    <div class="needed-date-icon">

                        <i class="ti ti-calendar-due"></i>

                    </div>

                    <div>

                        <span>
                            NEEDED BY
                        </span>

                        <strong>

                            @if ($order->needed_by_date)
                                {{ \Carbon\Carbon::parse($order->needed_by_date)->format('d') }}

                                <small>
                                    {{ \Carbon\Carbon::parse($order->needed_by_date)->format('M Y') }}
                                </small>
                            @else
                                -
                            @endif

                        </strong>

                    </div>

                </div>


            </div>

        </div>

    </div>
@endsection
@section('MapJS')
    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                const latitude = Number(
                    @json($order->latitude)
                );

                const longitude = Number(
                    @json($order->longitude)
                );


                const mapElement =
                    document.getElementById('orderMap');


                /*
                |--------------------------------------------------------------------------
                | No Location
                |--------------------------------------------------------------------------
                */

                if (
                    !latitude ||
                    !longitude ||
                    Number.isNaN(latitude) ||
                    Number.isNaN(longitude)
                ) {

                    mapElement.innerHTML = `

                <div style="
                    height:100%;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    flex-direction:column;
                    background:#f8fafc;
                    color:#98a2b3;
                ">

                    <i
                        class="ti ti-map-off"
                        style="
                            font-size:35px;
                            margin-bottom:8px;
                        ">
                    </i>

                    <span style="font-size:10px;">
                        ပို့ဆောင်ရမည့်နေရာ မသတ်မှတ်ရသေးပါ
                    </span>

                </div>

            `;

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | Create Map
                |--------------------------------------------------------------------------
                */

                const map = L.map(
                    'orderMap', {
                        scrollWheelZoom: false
                    }
                ).setView(
                    [latitude, longitude],
                    15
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
                ).addTo(map);


                /*
                |--------------------------------------------------------------------------
                | Custom Marker
                |--------------------------------------------------------------------------
                */

                const deliveryIcon = L.divIcon({

                    className: 'delivery-marker',

                    html: `

                <div style="
                    width:44px;
                    height:44px;
                    display:flex;
                    align-items:center;
                    justify-content:center;
                    border-radius:50%;
                    background:#ef4444;
                    border:4px solid white;
                    box-shadow:
                        0 5px 20px rgba(239,68,68,.4);
                    color:white;
                    font-size:21px;
                ">

                    <i class="ti ti-map-pin"></i>

                </div>

            `,

                    iconSize: [44, 44],

                    iconAnchor: [22, 22],

                    popupAnchor: [0, -22]

                });


                /*
                |--------------------------------------------------------------------------
                | Marker
                |--------------------------------------------------------------------------
                */

                const marker = L.marker(
                        [latitude, longitude], {
                            icon: deliveryIcon
                        }
                    )
                    .addTo(map);


                /*
                |--------------------------------------------------------------------------
                | Popup
                |--------------------------------------------------------------------------
                */

                marker.bindPopup(`

            <div style="
                min-width:180px;
            ">

                <strong style="
                    display:block;
                    margin-bottom:5px;
                    color:#344054;
                    font-size:12px;
                ">

                    <i
                        class="ti ti-map-pin"
                        style="color:#ef4444;">
                    </i>

                    Delivery Location

                </strong>


                <div style="
                    color:#667085;
                    font-size:10px;
                    line-height:1.5;
                ">

                    {{ $order->address ?? '-' }}

                </div>


                <div style="
                    margin-top:6px;
                    color:#98a2b3;
                    font-size:9px;
                ">

                    {{ $order->township ?? '-' }},
                    {{ $order->state_region ?? '-' }}

                </div>

            </div>

        `);


                marker.openPopup();


                /*
                |--------------------------------------------------------------------------
                | Fix Leaflet Size
                |--------------------------------------------------------------------------
                */

                setTimeout(
                    function() {

                        map.invalidateSize();

                    },
                    300
                );

            }

        );
    </script>
@endsection
