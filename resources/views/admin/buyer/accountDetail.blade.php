@extends('admin.layout.main')
@section('css')
    <style>
        /* =========================================================
               BUYER DETAIL PAGE
            ========================================================= */

        .buyer-detail-page {
            animation: pageFadeIn .5s ease;
        }


        @keyframes pageFadeIn {

            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        /* =========================================================
               HERO
            ========================================================= */

        .buyer-detail-hero {
            position: relative;

            overflow: hidden;

            padding: 30px;

            border-radius: 25px;

            color: #fff;

            background:
                linear-gradient(120deg,
                    #0f172a,
                    #1e1b4b 50%,
                    #312e81);

            box-shadow:
                0 18px 40px rgba(30, 27, 75, .2);
        }


        .buyer-hero-bg-circle {
            position: absolute;

            border-radius: 50%;

            background: rgba(255, 255, 255, .06);

            pointer-events: none;
        }


        .circle-one {
            width: 300px;
            height: 300px;

            right: -80px;
            top: -170px;
        }


        .circle-two {
            width: 170px;
            height: 170px;

            right: 180px;
            bottom: -120px;
        }


        .buyer-hero-profile {
            display: flex;

            align-items: center;

            gap: 18px;

            position: relative;

            z-index: 2;
        }


        .buyer-profile-logo {
            width: 75px;
            height: 75px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 22px;

            background: rgba(255, 255, 255, .13);

            border: 1px solid rgba(255, 255, 255, .2);

            backdrop-filter: blur(10px);

            font-size: 32px;

            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, .15);
        }


        .buyer-small-title {
            display: block;

            margin-bottom: 5px;

            color: #a5b4fc;

            font-size: 10px;

            font-weight: 800;

            letter-spacing: 1.5px;
        }


        .buyer-hero-profile h3 {
            margin: 0;

            font-weight: 800;
        }


        .buyer-hero-profile p {
            margin: 6px 0 0;

            color: rgba(255, 255, 255, .65);

            font-size: 11px;
        }


        .buyer-current-status {
            position: relative;

            z-index: 2;

            padding: 13px 18px;

            display: inline-block;

            min-width: 190px;

            border-radius: 16px;

            background: rgba(255, 255, 255, .08);

            border: 1px solid rgba(255, 255, 255, .13);

            backdrop-filter: blur(10px);

            text-align: left;
        }


        .buyer-current-status span {
            display: block;

            color: rgba(255, 255, 255, .5);

            font-size: 8px;

            letter-spacing: 1px;
        }


        .buyer-current-status strong {
            display: block;

            margin-top: 5px;

            font-size: 12px;
        }


        .detail-pending {
            color: #fbbf24;
        }


        .detail-active {
            color: #34d399;
        }


        .detail-suspended {
            color: #fb923c;
        }


        .detail-rejected {
            color: #fb7185;
        }


        .detail-closed {
            color: #94a3b8;
        }


        /* =========================================================
               STAT CARDS
            ========================================================= */

        .buyer-stat-card {
            display: flex;

            align-items: center;

            gap: 13px;

            min-height: 92px;

            padding: 15px;

            border-radius: 17px;

            background: #fff;

            border: 1px solid #e8ebf1;

            box-shadow:
                0 8px 23px rgba(31, 41, 55, .045);

            transition: .3s ease;
        }


        .buyer-stat-card:hover {
            transform: translateY(-5px);

            box-shadow:
                0 17px 30px rgba(31, 41, 55, .09);
        }


        .buyer-stat-icon {
            width: 44px;
            height: 44px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 13px;

            font-size: 20px;
        }


        .buyer-stat-icon.blue {
            color: #4f46e5;
            background: #eef0ff;
        }


        .buyer-stat-icon.orange {
            color: #d97706;
            background: #fff3dc;
        }


        .buyer-stat-icon.purple {
            color: #9333ea;
            background: #f6eaff;
        }


        .buyer-stat-icon.green {
            color: #059669;
            background: #e4f8ef;
        }


        .buyer-stat-card small {
            display: block;

            color: #929bac;

            font-size: 9px;
        }


        .buyer-stat-card strong {
            display: block;

            color: #29364c;

            font-size: 22px;

            line-height: 1.2;
        }


        /* =========================================================
               INFORMATION PANEL
            ========================================================= */

        .buyer-info-panel,
        .buyer-location-panel,
        .buyer-orders-panel {
            height: 100%;

            padding: 22px;

            border-radius: 20px;

            background: #fff;

            border: 1px solid #e8ebf1;

            box-shadow:
                0 8px 25px rgba(31, 41, 55, .045);
        }


        .buyer-panel-heading,
        .buyer-orders-header {
            display: flex;

            align-items: center;
            justify-content: space-between;

            margin-bottom: 20px;
        }


        .buyer-panel-heading span,
        .buyer-orders-header span {
            color: #9ba4b3;

            font-size: 8px;

            font-weight: 800;

            letter-spacing: 1.2px;
        }


        .buyer-panel-heading h5,
        .buyer-orders-header h5 {
            margin: 3px 0 0;

            color: #354158;

            font-size: 15px;

            font-weight: 800;
        }


        .panel-heading-icon {
            width: 38px;
            height: 38px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 11px;

            color: #4f46e5;

            background: #eef0ff;
        }


        /* =========================================================
               PROFILE GRID
            ========================================================= */

        .buyer-profile-grid {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 10px;
        }


        .profile-field {
            display: flex;

            align-items: center;

            gap: 10px;

            padding: 12px;

            border-radius: 13px;

            background: #fafbfc;

            border: 1px solid #eef0f4;

            transition: .3s ease;
        }


        .profile-field:hover {
            background: #f7f7ff;

            border-color: #dfe1ff;

            transform: translateX(3px);
        }


        .field-icon {
            width: 34px;
            height: 34px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 10px;

            font-size: 15px;
        }


        .field-icon.business {
            color: #4f46e5;
            background: #eef0ff;
        }


        .field-icon.user {
            color: #0284c7;
            background: #e5f6ff;
        }


        .field-icon.license {
            color: #9333ea;
            background: #f5eaff;
        }


        .field-icon.phone {
            color: #059669;
            background: #e5f9ef;
        }


        .field-icon.email {
            color: #d97706;
            background: #fff3dc;
        }


        .field-icon.id {
            color: #64748b;
            background: #eef1f4;
        }


        .profile-field small {
            display: block;

            color: #9aa3b1;

            font-size: 8px;
        }


        .profile-field strong {
            display: block;

            margin-top: 2px;

            color: #465268;

            font-size: 10px;

            overflow: hidden;

            text-overflow: ellipsis;
        }


        /* =========================================================
               LOCATION
            ========================================================= */

        .buyer-location-panel {
            background:
                linear-gradient(145deg,
                    #f8fbff,
                    #f5f4ff);
        }


        .location-panel-top {
            display: flex;

            align-items: center;

            gap: 12px;

            margin-bottom: 20px;
        }


        .location-big-icon {
            width: 45px;
            height: 45px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 14px;

            color: #4f46e5;

            background: #fff;

            box-shadow:
                0 5px 15px rgba(79, 70, 229, .08);

            font-size: 21px;
        }


        .location-panel-top span {
            color: #9ba4b3;

            font-size: 8px;

            letter-spacing: 1px;

            font-weight: 800;
        }


        .location-panel-top h5 {
            margin: 3px 0 0;

            color: #354158;

            font-size: 15px;
        }


        .location-address {
            display: flex;

            gap: 10px;

            padding: 14px;

            border-radius: 14px;

            background: #fff;

            border: 1px solid #e9ecf5;
        }


        .location-address>i {
            color: #ef4444;

            font-size: 18px;
        }


        .location-address small,
        .location-row small,
        .coordinates-box small {
            display: block;

            color: #9ba4b3;

            font-size: 8px;
        }


        .location-address p {
            margin: 3px 0 0;

            color: #48556b;

            font-size: 11px;

            line-height: 1.6;
        }


        .location-row {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 10px;

            margin-top: 10px;
        }


        .location-row>div {
            padding: 12px;

            border-radius: 13px;

            background: rgba(255, 255, 255, .75);

            border: 1px solid #e8ebf4;
        }


        .location-row strong {
            display: block;

            margin-top: 4px;

            color: #48556b;

            font-size: 10px;
        }


        .coordinates-box {
            display: flex;

            align-items: center;

            justify-content: space-around;

            margin-top: 10px;

            padding: 12px;

            border-radius: 13px;

            background: #1e293b;

            color: #fff;
        }


        .coordinates-box strong {
            display: block;

            margin-top: 3px;

            font-size: 10px;
        }


        .coordinates-box small {
            color: #94a3b8;
        }


        .coordinate-divider {
            width: 1px;

            height: 28px;

            background: #475569;
        }


        /* =========================================================
               ORDERS
            ========================================================= */

        .buyer-orders-panel {
            min-height: 200px;
        }


        .view-all-orders {
            display: inline-flex;

            align-items: center;

            gap: 5px;

            padding: 7px 11px;

            border-radius: 9px;

            color: #4f46e5;

            background: #eef0ff;

            text-decoration: none;

            font-size: 9px;

            font-weight: 700;

            transition: .3s ease;
        }


        .view-all-orders:hover {
            color: #fff;

            background: #4f46e5;
        }


        .buyer-order-row {
            display: grid;

            grid-template-columns:
                90px 1.5fr 1fr 1fr 100px 38px;

            align-items: center;

            gap: 12px;

            padding: 12px;

            margin-bottom: 8px;

            border-radius: 13px;

            background: #fafbfc;

            border: 1px solid #edf0f4;

            transition: .3s ease;
        }


        .buyer-order-row:hover {
            background: #fff;

            border-color: #dfe2ff;

            transform: translateX(4px);

            box-shadow:
                0 7px 18px rgba(31, 41, 55, .05);
        }


        .order-row-number {
            color: #7c3aed;

            font-size: 10px;

            font-weight: 800;
        }


        .order-row-crop {
            display: flex;

            align-items: center;

            gap: 8px;
        }


        .mini-crop-icon {
            width: 32px;
            height: 32px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 9px;

            color: #059669;

            background: #e7f8ef;
        }


        .order-row-crop small,
        .order-row-value small {
            display: block;

            color: #9aa3b1;

            font-size: 8px;
        }


        .order-row-crop strong,
        .order-row-value strong {
            display: block;

            color: #465268;

            font-size: 10px;
        }


        .mini-order-status {
            display: inline-block;

            padding: 5px 8px;

            border-radius: 15px;

            font-size: 8px;

            font-weight: 700;
        }


        .mini-order-status.status-pending {
            color: #a66c00;
            background: #fff2d0;
        }


        .mini-order-status.status-approved,
        .mini-order-status.status-accepted {
            color: #138453;
            background: #e3f8ec;
        }


        .mini-order-status.status-completed,
        .mini-order-status.status-delivered {
            color: #087c9f;
            background: #e1f6fb;
        }


        .mini-order-status.status-rejected {
            color: #c53838;
            background: #ffe8e8;
        }


        .row-view-btn {
            width: 31px;
            height: 31px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 9px;

            color: #64748b;

            background: #edf0f4;

            text-decoration: none;

            transition: .3s ease;
        }


        .row-view-btn:hover {
            color: #fff;

            background: #4f46e5;

            transform: translateX(3px);
        }


        /* =========================================================
               EMPTY
            ========================================================= */

        .no-orders {
            padding: 45px 20px;

            text-align: center;
        }


        .no-orders>i {
            display: block;

            margin-bottom: 10px;

            color: #c4cbd6;

            font-size: 35px;
        }


        .no-orders h6 {
            color: #566176;
        }


        .no-orders p {
            color: #9ba4b3;

            font-size: 10px;
        }


        /* =========================================================
               RESPONSIVE
            ========================================================= */

        @media (max-width: 991px) {

            .buyer-current-status {
                width: 100%;
            }

        }


        @media (max-width: 767px) {

            .buyer-detail-hero {
                padding: 22px;
            }


            .buyer-profile-grid {
                grid-template-columns: 1fr;
            }


            .buyer-order-row {
                grid-template-columns:
                    1fr 1fr;

                gap: 12px;
            }


            .order-row-number {
                grid-column: 1 / -1;
            }

        }


        @media (max-width: 480px) {

            .buyer-hero-profile {
                align-items: flex-start;
            }


            .buyer-profile-logo {
                width: 58px;
                height: 58px;

                font-size: 24px;
            }


            .buyer-hero-profile h3 {
                font-size: 18px;
            }


            .buyer-profile-grid {
                grid-template-columns: 1fr;
            }


            .location-row {
                grid-template-columns: 1fr;
            }

        }

        /* =========================================================
           BUYER MAP
        ========================================================= */

        .buyer-map-wrapper {
            position: relative;

            overflow: hidden;

            margin-top: 12px;

            height: 230px;

            border-radius: 16px;

            border: 1px solid #e5e7eb;

            background: #eef2f7;

            box-shadow:
                0 8px 20px rgba(15, 23, 42, .06);

            transition: .3s ease;
        }


        .buyer-map-wrapper:hover {

            transform: translateY(-2px);

            box-shadow:
                0 14px 28px rgba(15, 23, 42, .10);

        }


        #buyerMap {

            width: 100%;

            height: 100%;

            z-index: 1;
        }


        /* =========================================================
           MAP BADGE
        ========================================================= */

        .map-location-badge {

            position: absolute;

            top: 12px;

            left: 12px;

            z-index: 999;

            display: flex;

            align-items: center;

            gap: 6px;

            padding: 7px 11px;

            border-radius: 10px;

            color: #334155;

            background: rgba(255, 255, 255, .92);

            border: 1px solid rgba(255, 255, 255, .8);

            box-shadow:
                0 5px 15px rgba(15, 23, 42, .12);

            backdrop-filter: blur(8px);

            font-size: 9px;

            font-weight: 700;
        }


        .map-location-badge i {

            color: #ef4444;

            font-size: 14px;

        }


        /* =========================================================
           LEAFLET CUSTOMIZATION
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
                0 5px 15px rgba(15, 23, 42, .12) !important;

        }


        .leaflet-control-zoom a {

            color: #475569 !important;

            background: rgba(255, 255, 255, .95) !important;

            border: none !important;

        }


        .leaflet-control-zoom a:hover {

            color: #4f46e5 !important;

            background: #eef0ff !important;

        }


        .buyer-map-popup {

            min-width: 180px;

        }


        .buyer-map-popup-title {

            margin-bottom: 5px;

            color: #334155;

            font-size: 12px;

            font-weight: 800;

        }


        .buyer-map-popup-address {

            margin: 0;

            color: #64748b;

            font-size: 10px;

            line-height: 1.5;

        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-4 buyer-detail-page">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ကုမ္ပဏီစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item" aria-current="page"><a href="{{ route('buyer#accountList') }}">ကုမ္ပဏီစာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">ကုမ္ပဏီအချက်အလက်</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        {{-- =========================================================
        HERO
    ========================================================== --}}

        <div class="buyer-detail-hero mb-4">

            <div class="buyer-hero-bg-circle circle-one"></div>
            <div class="buyer-hero-bg-circle circle-two"></div>

            <div class="row align-items-center position-relative">

                <div class="col-lg-8">

                    <div class="buyer-hero-profile">

                        <div class="buyer-profile-logo">

                            <i class="ti ti-building-store"></i>

                        </div>

                        <div>

                            <span class="buyer-small-title">
                                BUYER ACCOUNT
                            </span>

                            <h3>
                                {{ $buyer->business_name ?? 'Buyer Account' }}
                            </h3>

                            <p>
                                <i class="ti ti-user me-1"></i>

                                {{ $buyer->name ?? '-' }}

                                <span class="mx-2">•</span>

                                {{ $buyer->email ?? '-' }}
                            </p>

                        </div>

                    </div>

                </div>


                <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">

                    @php

                        $status = strtolower($buyer->status ?? 'pending');

                        $statusMap = [
                            'pending' => [
                                'text' => 'စောင့်ဆိုင်းနေသည်',
                                'class' => 'detail-pending',
                                'icon' => 'ti-clock',
                            ],

                            'active' => [
                                'text' => 'အသုံးပြုနေသည်',
                                'class' => 'detail-active',
                                'icon' => 'ti-circle-check',
                            ],

                            'approved' => [
                                'text' => 'အတည်ပြုထားသည်',
                                'class' => 'detail-active',
                                'icon' => 'ti-circle-check',
                            ],

                            'suspended' => [
                                'text' => 'ယာယီရပ်ဆိုင်းထားသည်',
                                'class' => 'detail-suspended',
                                'icon' => 'ti-player-pause',
                            ],

                            'rejected' => [
                                'text' => 'ပယ်ချထားသည်',
                                'class' => 'detail-rejected',
                                'icon' => 'ti-x',
                            ],

                            'closed' => [
                                'text' => 'ပိတ်ထားသည်',
                                'class' => 'detail-closed',
                                'icon' => 'ti-lock',
                            ],
                        ];

                        $currentStatus = $statusMap[$status] ?? $statusMap['pending'];

                    @endphp


                    <div class="buyer-current-status">

                        <span>
                            ACCOUNT STATUS
                        </span>

                        <strong class="{{ $currentStatus['class'] }}">

                            <i class="ti {{ $currentStatus['icon'] }}"></i>

                            {{ $currentStatus['text'] }}

                        </strong>

                    </div>

                </div>

            </div>

        </div>



        {{-- =========================================================
        STATISTICS
    ========================================================== --}}

        <div class="row g-3 mb-4">

            <div class="col-6 col-xl-3">

                <div class="buyer-stat-card">

                    <div class="buyer-stat-icon blue">
                        <i class="ti ti-file-invoice"></i>
                    </div>

                    <div>

                        <small>
                            စုစုပေါင်း Order
                        </small>

                        <strong>
                            {{ $totalOrders }}
                        </strong>

                    </div>

                </div>

            </div>


            <div class="col-6 col-xl-3">

                <div class="buyer-stat-card">

                    <div class="buyer-stat-icon orange">
                        <i class="ti ti-clock"></i>
                    </div>

                    <div>

                        <small>
                            စောင့်ဆိုင်းနေသည်
                        </small>

                        <strong>
                            {{ $pendingOrders }}
                        </strong>

                    </div>

                </div>

            </div>


            <div class="col-6 col-xl-3">

                <div class="buyer-stat-card">

                    <div class="buyer-stat-icon purple">
                        <i class="ti ti-progress"></i>
                    </div>

                    <div>

                        <small>
                            လုပ်ဆောင်နေသည်
                        </small>

                        <strong>
                            {{ $activeOrders }}
                        </strong>

                    </div>

                </div>

            </div>


            <div class="col-6 col-xl-3">

                <div class="buyer-stat-card">

                    <div class="buyer-stat-icon green">
                        <i class="ti ti-circle-check"></i>
                    </div>

                    <div>

                        <small>
                            ပြီးစီးပြီး
                        </small>

                        <strong>
                            {{ $completedOrders }}
                        </strong>

                    </div>

                </div>

            </div>

        </div>



        {{-- =========================================================
        MAIN INFORMATION
    ========================================================== --}}

        <div class="row g-4 mb-4">


            {{-- =====================================================
            BUSINESS PROFILE
        ====================================================== --}}

            <div class="col-lg-7">

                <div class="buyer-info-panel">

                    <div class="buyer-panel-heading">

                        <div>

                            <span>
                                BUSINESS PROFILE
                            </span>

                            <h5>
                                လုပ်ငန်းအချက်အလက်
                            </h5>

                        </div>

                        <div class="panel-heading-icon">
                            <i class="ti ti-building-store"></i>
                        </div>

                    </div>


                    <div class="buyer-profile-grid">

                        {{-- Business --}}
                        <div class="profile-field">

                            <div class="field-icon business">
                                <i class="ti ti-building"></i>
                            </div>

                            <div>

                                <small>
                                    လုပ်ငန်းအမည်
                                </small>

                                <strong>
                                    {{ $buyer->business_name ?? '-' }}
                                </strong>

                            </div>

                        </div>


                        {{-- Owner --}}
                        <div class="profile-field">

                            <div class="field-icon user">
                                <i class="ti ti-user"></i>
                            </div>

                            <div>

                                <small>
                                    ပိုင်ရှင်အမည်
                                </small>

                                <strong>
                                    {{ $buyer->name ?? '-' }}
                                </strong>

                            </div>

                        </div>


                        {{-- License --}}
                        <div class="profile-field">

                            <div class="field-icon license">
                                <i class="ti ti-id"></i>
                            </div>

                            <div>

                                <small>
                                    လိုင်စင်နံပါတ်
                                </small>

                                <strong>
                                    {{ $buyer->license_no ?? '-' }}
                                </strong>

                            </div>

                        </div>


                        {{-- Phone --}}
                        <div class="profile-field">

                            <div class="field-icon phone">
                                <i class="ti ti-phone"></i>
                            </div>

                            <div>

                                <small>
                                    ဖုန်းနံပါတ်
                                </small>

                                <strong>
                                    {{ $buyer->phone ?? '-' }}
                                </strong>

                            </div>

                        </div>


                        {{-- Email --}}
                        <div class="profile-field">

                            <div class="field-icon email">
                                <i class="ti ti-mail"></i>
                            </div>

                            <div>

                                <small>
                                    Email
                                </small>

                                <strong>
                                    {{ $buyer->email ?? '-' }}
                                </strong>

                            </div>

                        </div>


                        {{-- User ID --}}
                        <div class="profile-field">

                            <div class="field-icon id">
                                <i class="ti ti-hash"></i>
                            </div>

                            <div>

                                <small>
                                    Account ID
                                </small>

                                <strong>
                                    #{{ $buyer->user_id }}
                                </strong>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            {{-- =====================================================
    BUSINESS LOCATION + MAP
====================================================== --}}

            <div class="col-lg-5">

                <div class="buyer-location-panel">

                    {{-- Header --}}
                    <div class="location-panel-top">

                        <div class="location-big-icon">
                            <i class="ti ti-map-pin"></i>
                        </div>

                        <div>
                            <span>
                                BUSINESS LOCATION
                            </span>

                            <h5>
                                လုပ်ငန်းတည်နေရာ
                            </h5>
                        </div>

                    </div>


                    {{-- Address --}}
                    <div class="location-address">

                        <i class="ti ti-map-2"></i>

                        <div>

                            <small>
                                လိပ်စာ
                            </small>

                            <p>
                                {{ $buyer->address ?? '-' }}
                            </p>

                        </div>

                    </div>


                    {{-- Township / State --}}
                    <div class="location-row">

                        <div>

                            <small>
                                မြို့နယ်
                            </small>

                            <strong>
                                {{ $buyer->township ?? '-' }}
                            </strong>

                        </div>

                        <div>

                            <small>
                                တိုင်းဒေသကြီး / ပြည်နယ်
                            </small>

                            <strong>
                                {{ $buyer->state_region ?? '-' }}
                            </strong>

                        </div>

                    </div>


                    {{-- =================================================
            MAP
        ================================================== --}}

                    <div class="buyer-map-wrapper">

                        <div id="buyerMap"></div>

                        {{-- Map Overlay --}}
                        <div class="map-location-badge">

                            <i class="ti ti-map-pin"></i>

                            <span>
                                လုပ်ငန်းတည်နေရာ
                            </span>

                        </div>

                    </div>


                    {{-- Coordinates --}}
                    <div class="coordinates-box">

                        <div>

                            <small>
                                LATITUDE
                            </small>

                            <strong>
                                {{ $buyer->latitude ?? '-' }}
                            </strong>

                        </div>

                        <div class="coordinate-divider"></div>

                        <div>

                            <small>
                                LONGITUDE
                            </small>

                            <strong>
                                {{ $buyer->longitude ?? '-' }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>



            {{-- =========================================================
        RECENT ORDERS
    ========================================================== --}}

            <div class="buyer-orders-panel">

                <div class="buyer-orders-header">

                    <div>

                        <span>
                            ORDER ACTIVITY
                        </span>

                        <h5>
                            နောက်ဆုံးဝယ်ယူရန်တောင်းဆိုချက်များ
                        </h5>

                    </div>


                    <a href="{{ route('buyer#orderList', $buyer->id) }}" class="view-all-orders">

                        အားလုံးကြည့်ရန်

                        <i class="ti ti-arrow-right"></i>

                    </a>

                </div>


                @forelse($orderList->take(5)
                        as $order)
                    <div class="buyer-order-row">


                        {{-- Number --}}
                        <div class="order-row-number">

                            #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}

                        </div>


                        {{-- Crop --}}
                        <div class="order-row-crop">

                            <div class="mini-crop-icon">
                                <i class="ti ti-plant-2"></i>
                            </div>

                            <div>

                                <small>
                                    သီးနှံ
                                </small>

                                <strong>
                                    {{ $order->crop_name ?? '-' }}
                                </strong>

                            </div>

                        </div>


                        {{-- Quantity --}}
                        <div class="order-row-value">

                            <small>
                                ပမာဏ
                            </small>

                            <strong>

                                {{ number_format($order->quantity_required ?? 0, 2) }}

                                {{ $order->unit ?? '' }}

                            </strong>

                        </div>


                        {{-- Date --}}
                        <div class="order-row-value">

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


                        {{-- Status --}}
                        <div>

                            @php
                                $rowStatus = strtolower($order->status ?? 'pending');
                            @endphp

                            <span class="mini-order-status
                        status-{{ $rowStatus }}">

                                {{ ucfirst($rowStatus) }}

                            </span>

                        </div>


                        {{-- Detail --}}
                        <div>

                            <a href="{{ route('buyer#orderDetail', $order->id) }}" class="row-view-btn">

                                <i class="ti ti-chevron-right"></i>

                            </a>

                        </div>

                    </div>

                @empty

                    <div class="no-orders">

                        <i class="ti ti-file-off"></i>

                        <h6>
                            Order မရှိသေးပါ
                        </h6>

                        <p>
                            ဒီ Buyer မှာ ဝယ်ယူရန်တောင်းဆိုချက် မရှိသေးပါ။
                        </p>

                    </div>
                @endforelse

            </div>

        </div>
    @endsection
    @section('MapJS')
        <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                /*
                |--------------------------------------------------------------------------
                | Buyer Coordinates
                |--------------------------------------------------------------------------
                */

                const latitude = Number(
                    @json($buyer->latitude)
                );

                const longitude = Number(
                    @json($buyer->longitude)
                );


                /*
                |--------------------------------------------------------------------------
                | Check Coordinates
                |--------------------------------------------------------------------------
                */

                if (
                    !latitude ||
                    !longitude ||
                    Number.isNaN(latitude) ||
                    Number.isNaN(longitude)
                ) {

                    document.getElementById('buyerMap').innerHTML = `
                        <div style="
                            height:100%;
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            flex-direction:column;
                            color:#94a3b8;
                            background:#f8fafc;
                        ">

                            <i class="ti ti-map-off"
                            style="font-size:32px;margin-bottom:8px;">
                            </i>

                            <span style="font-size:11px;">
                                တည်နေရာအချက်အလက် မရှိသေးပါ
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

                const map = L.map('buyerMap', {

                    zoomControl: true,

                    scrollWheelZoom: false

                }).setView(
                    [latitude, longitude],
                    15
                );


                /*
                |--------------------------------------------------------------------------
                | OpenStreetMap Tiles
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
                | Custom Buyer Icon
                |--------------------------------------------------------------------------
                */

                const buyerIcon = L.divIcon({

                    className: 'buyer-map-marker',

                    html: `
                        <div style="
                            width:42px;
                            height:42px;
                            border-radius:50%;
                            background:#4f46e5;
                            border:4px solid white;
                            box-shadow:
                                0 5px 18px rgba(79,70,229,.4);
                            display:flex;
                            align-items:center;
                            justify-content:center;
                            color:white;
                            font-size:20px;
                        ">

                            <i class="ti ti-building-store"></i>

                        </div>
                    `,

                    iconSize: [42, 42],

                    iconAnchor: [21, 21],

                    popupAnchor: [0, -22]

                });


                /*
                |--------------------------------------------------------------------------
                | Marker
                |--------------------------------------------------------------------------
                */

                const marker = L.marker(
                    [latitude, longitude], {
                        icon: buyerIcon
                    }
                ).addTo(map);


                /*
                |--------------------------------------------------------------------------
                | Popup
                |--------------------------------------------------------------------------
                */

                marker.bindPopup(`

                <div class="buyer-map-popup">

            <div class="buyer-map-popup-title">

                <i class="ti ti-building-store"
                   style="color:#4f46e5;">
                </i>

                {{ $buyer->business_name ?? 'Buyer' }}

            </div>

            <p class="buyer-map-popup-address">

                {{ $buyer->address ?? '-' }}

            </p>

            <div style="
                margin-top:7px;
                font-size:9px;
                color:#94a3b8;
            ">

                📍 {{ $buyer->township ?? '-' }},
                {{ $buyer->state_region ?? '-' }}

            </div>

                </div>

            `);


                /*
                |--------------------------------------------------------------------------
                | Open Popup Automatically
                |--------------------------------------------------------------------------
                */

                marker.openPopup();


                /*
                |--------------------------------------------------------------------------
                | Fix Map Size
                |--------------------------------------------------------------------------
                */

                setTimeout(function() {

                    map.invalidateSize();

                }, 300);


            });
        </script>
    @endsection
