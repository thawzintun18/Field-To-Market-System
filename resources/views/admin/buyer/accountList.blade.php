@extends('admin.layout.main')
@section('css')
    <style>
        :root {
            --primary: #315c72;
            --primary-dark: #24495c;

            --teal: #3a8f8c;
            --mint: #e7f5f2;

            --gold: #c9953b;
            --gold-light: #fbf4e5;

            --purple: #7566a8;
            --purple-light: #f1eef9;

            --rose: #bd7182;
            --rose-light: #f9eef1;

            --blue: #5683a6;
            --blue-light: #edf4f8;

            --text-dark: #263640;
            --text-normal: #52636c;
            --text-muted: #7c8b92;

            --border: #e4eaed;
            --card-bg: #ffffff;
            --page-bg: #f7f9fa;
        }


        /* =========================================================
       PAGE HEADER
    ========================================================= */

        .buyer-page-header {
            background: #ffffff;

            border: 1px solid var(--border);

            border-radius: 18px;

            padding: 22px 25px;

            display: flex;
            align-items: center;
            justify-content: space-between;

            box-shadow: 0 5px 25px rgba(39, 58, 68, 0.06);
        }

        .buyer-page-header>div:first-child {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .buyer-title-icon {
            width: 56px;
            height: 56px;

            border-radius: 16px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #fff;

            font-size: 27px;

            background: linear-gradient(135deg,
                    #315c72,
                    #3a8f8c);

            box-shadow:
                0 8px 18px rgba(49, 92, 114, 0.18);
        }

        .buyer-page-header h4 {
            color: var(--text-dark);

            font-size: 21px;

            font-weight: 700;
        }

        .buyer-page-header p {
            color: var(--text-muted);

            font-size: 15px;
        }

        .buyer-count {
            display: flex;
            align-items: center;
            gap: 7px;

            padding: 10px 16px;

            border-radius: 12px;

            color: var(--primary);

            background: var(--blue-light);

            border: 1px solid #dbe8ef;

            font-size: 15px;

            font-weight: 700;
        }

        .buyer-count i {
            font-size: 20px;
        }


        /* =========================================================
       CARD
    ========================================================= */

        .buyer-card {
            position: relative;

            height: 100%;

            padding: 22px;

            overflow: hidden;

            background: var(--card-bg);

            border: 1px solid var(--border);

            border-radius: 20px;

            box-shadow:
                0 6px 24px rgba(40, 55, 65, 0.055);

            transition:
                transform 0.3s ease,
                box-shadow 0.3s ease,
                border-color 0.3s ease;

            animation: cardShow 0.5s ease both;

            animation-delay: var(--delay);
        }

        .buyer-card:hover {
            transform: translateY(-5px);

            border-color: #cad9df;

            box-shadow:
                0 15px 35px rgba(40, 55, 65, 0.11);
        }

        @keyframes cardShow {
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
       DECORATIVE CIRCLES
    ========================================================= */

        .buyer-bg-circle {
            position: absolute;

            border-radius: 50%;

            pointer-events: none;
        }

        .circle-one {
            width: 130px;
            height: 130px;

            right: -70px;
            top: -70px;

            background: rgba(58, 143, 140, 0.055);
        }

        .circle-two {
            width: 90px;
            height: 90px;

            left: -45px;
            bottom: -45px;

            background: rgba(117, 102, 168, 0.045);
        }


        /* =========================================================
       CARD TOP
    ========================================================= */

        .buyer-card-top {
            position: relative;
            z-index: 2;

            display: flex;
            align-items: center;

            gap: 14px;

            margin-bottom: 20px;
        }

        .buyer-avatar {
            width: 62px;
            height: 62px;

            flex-shrink: 0;

            border-radius: 17px;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;

            color: var(--primary);

            background: linear-gradient(135deg,
                    #edf4f8,
                    #e5f4f1);

            border: 1px solid #dbe8ec;

            box-shadow:
                0 5px 15px rgba(49, 92, 114, 0.08);
        }

        .buyer-avatar i {
            font-size: 31px;
        }

        .buyer-avatar img {
            width: 100%;
            height: 100%;

            object-fit: cover;
        }

        .buyer-main-info {
            min-width: 0;
            flex: 1;
        }

        .buyer-main-info h5 {
            margin-bottom: 4px !important;

            color: var(--text-dark);

            font-size: 18px;

            font-weight: 700;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;
        }

        .buyer-type {
            display: inline-flex;

            align-items: center;

            gap: 5px;

            color: var(--teal);

            font-size: 13px;

            font-weight: 600;
        }

        .buyer-type i {
            font-size: 15px;
        }


        /* =========================================================
       STATUS
    ========================================================= */

        .buyer-status-badge {
            flex-shrink: 0;

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 7px 11px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: 700;

            white-space: nowrap;
        }

        .status-dot {
            width: 7px;
            height: 7px;

            border-radius: 50%;

            background: currentColor;
        }


        /* Pending */

        .status-pending {
            color: #a87520;

            background: #fbf4e5;

            border: 1px solid #f1e3c5;
        }


        /* Active */

        .status-active {
            color: #398276;

            background: #e7f5f2;

            border: 1px solid #cfe9e5;
        }


        /* Approved */

        .status-approved {
            color: #4e7d62;

            background: #eaf4ed;

            border: 1px solid #d5e7da;
        }


        /* Suspended */

        .status-suspended {
            color: #aa7650;

            background: #faf0e8;

            border: 1px solid #f0ddd0;
        }


        /* Rejected */

        .status-rejected {
            color: #ad6475;

            background: #f9eef1;

            border: 1px solid #efd9df;
        }


        /* Closed */

        .status-closed {
            color: #727d83;

            background: #f0f2f3;

            border: 1px solid #e0e4e6;
        }


        /* =========================================================
       BUSINESS BOX
    ========================================================= */

        .buyer-business-box {
            position: relative;
            z-index: 2;

            display: flex;

            align-items: center;

            gap: 13px;

            padding: 14px 15px;

            margin-bottom: 18px;

            border-radius: 14px;

            background: linear-gradient(135deg,
                    #f4f8fa,
                    #f0f7f6);

            border: 1px solid #e1ebed;
        }

        .business-icon {
            width: 43px;
            height: 43px;

            flex-shrink: 0;

            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #fff;

            background: linear-gradient(135deg,
                    #315c72,
                    #3a8f8c);

            font-size: 21px;
        }

        .buyer-business-box span {
            display: block;

            color: var(--text-muted);

            font-size: 13px;

            margin-bottom: 3px;
        }

        .buyer-business-box strong {
            display: block;

            color: var(--primary-dark);

            font-size: 16px;

            font-weight: 700;
        }


        /* =========================================================
       INFORMATION GRID
    ========================================================= */

        .buyer-info-grid {
            position: relative;
            z-index: 2;

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 12px;

            margin-bottom: 18px;
        }

        .buyer-info-item {
            min-width: 0;

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 11px;

            border-radius: 13px;

            background: #fcfdfd;

            border: 1px solid #edf0f2;

            transition: 0.25s ease;
        }

        .buyer-info-item:hover {
            background: #f8fafb;

            border-color: #dce5e9;
        }

        .info-icon {
            width: 38px;
            height: 38px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 10px;

            font-size: 18px;
        }


        /* Owner - Blue */

        .owner-icon {
            color: #5683a6;

            background: #edf4f8;
        }


        /* Phone - Teal */

        .phone-icon {
            color: #3a8f8c;

            background: #e7f5f2;
        }


        /* Email - Purple */

        .email-icon {
            color: #7566a8;

            background: #f1eef9;
        }


        /* License - Gold */

        .license-icon {
            color: #b1812e;

            background: #fbf4e5;
        }


        .buyer-info-item small {
            display: block;

            color: var(--text-muted);

            font-size: 12px;

            margin-bottom: 3px;
        }

        .buyer-info-item strong {
            display: block;

            color: #3c4c54;

            font-size: 14px;

            font-weight: 650;

            line-height: 1.4;
        }


        /* =========================================================
       LOCATION
    ========================================================= */

        .buyer-location {
            position: relative;
            z-index: 2;

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 13px 14px;

            margin-bottom: 18px;

            border-radius: 13px;

            background: #fbf7f9;

            border: 1px solid #f0e4e8;
        }

        .location-icon {
            width: 42px;
            height: 42px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 11px;

            color: var(--rose);

            background: var(--rose-light);

            font-size: 21px;
        }

        .buyer-location small {
            display: block;

            color: var(--text-muted);

            font-size: 12px;

            margin-bottom: 3px;
        }

        .buyer-location p {
            margin: 0;

            color: #46565d;

            font-size: 14px;

            font-weight: 600;
        }


        /* =========================================================
       STATUS CONTROL
    ========================================================= */

        .buyer-status-control {
            position: relative;
            z-index: 2;

            padding: 14px;

            margin-bottom: 17px;

            border-radius: 14px;

            background: #f8fafb;

            border: 1px solid #e5ebee;
        }

        .status-control-title {
            margin-bottom: 8px;
        }

        .status-control-title span {
            display: flex;

            align-items: center;

            gap: 6px;

            color: #42535b;

            font-size: 14px;

            font-weight: 700;
        }

        .status-control-title i {
            color: var(--teal);

            font-size: 18px;
        }

        .buyer-status-select {
            min-height: 44px;

            padding: 9px 13px;

            border-radius: 10px;

            border: 1px solid #d6e0e4;

            background: #ffffff;

            color: #46565d;

            font-size: 14px;

            font-weight: 600;

            box-shadow: none;

            cursor: pointer;

            transition: 0.25s ease;
        }

        .buyer-status-select:hover {
            border-color: #aebfc6;
        }

        .buyer-status-select:focus {
            border-color: var(--teal);

            box-shadow:
                0 0 0 3px rgba(58, 143, 140, 0.12);
        }


        /* =========================================================
       ACTION BUTTONS
    ========================================================= */

        .buyer-actions {
            position: relative;
            z-index: 2;

            display: flex;

            flex-direction: column;

            gap: 9px;
        }

        .buyer-action {
            min-height: 47px;

            display: flex;

            align-items: center;

            gap: 9px;

            padding: 11px 14px;

            border-radius: 11px;

            text-decoration: none;

            font-size: 14px;

            font-weight: 700;

            transition: all 0.25s ease;
        }

        .buyer-action i:first-child {
            font-size: 19px;
        }

        .buyer-action .arrow-icon {
            margin-left: auto;

            font-size: 17px;

            transition: 0.25s ease;
        }

        .buyer-action:hover .arrow-icon {
            transform: translateX(4px);
        }


        /* =========================================================
       PRIMARY BUTTON
    ========================================================= */

        .primary-action {
            color: #ffffff;

            background: linear-gradient(135deg,
                    #315c72,
                    #3a8f8c);

            box-shadow:
                0 5px 15px rgba(49, 92, 114, 0.16);
        }

        .primary-action:hover {
            color: #ffffff;

            transform: translateY(-2px);

            box-shadow:
                0 8px 20px rgba(49, 92, 114, 0.22);
        }


        /* =========================================================
       SECONDARY BUTTON
    ========================================================= */

        .secondary-action {
            color: #7566a8;

            background: #f5f2fa;

            border: 1px solid #e4dff0;
        }

        .secondary-action:hover {
            color: #665796;

            background: #eeeaf7;

            border-color: #d5cee7;

            transform: translateY(-2px);
        }


        /* =========================================================
       EMPTY STATE
    ========================================================= */

        .buyer-empty {
            padding: 65px 25px;

            text-align: center;

            background: #ffffff;

            border: 1px dashed #d7e1e5;

            border-radius: 20px;
        }

        .empty-circle {
            width: 82px;
            height: 82px;

            margin: 0 auto 18px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            color: var(--purple);

            background: var(--purple-light);

            font-size: 38px;
        }

        .buyer-empty h5 {
            margin-bottom: 8px;

            color: var(--text-dark);

            font-size: 19px;

            font-weight: 700;
        }

        .buyer-empty p {
            margin-bottom: 0;

            color: var(--text-muted);

            font-size: 15px;
        }


        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 767px) {

            .buyer-page-header {
                padding: 18px;

                align-items: flex-start;

                flex-direction: column;

                gap: 15px;
            }

            .buyer-title-icon {
                width: 49px;
                height: 49px;

                font-size: 23px;
            }

            .buyer-page-header h4 {
                font-size: 19px;
            }

            .buyer-page-header p {
                font-size: 14px;
            }

            .buyer-count {
                width: 100%;

                justify-content: center;
            }

            .buyer-card {
                padding: 18px;
            }

            .buyer-main-info h5 {
                font-size: 16px;
            }

            .buyer-status-badge {
                padding: 6px 8px;

                font-size: 11px;
            }

            .buyer-info-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-4">

        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ကုမ္ပဏီစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item" aria-current="page">ကုမ္ပဏီစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        {{-- =========================
        PAGE HEADER
    ========================== --}}
        <div class="buyer-page-header mb-4">

            <div>
                <div class="buyer-title-icon">
                    <i class="ti ti-building-bank"></i>
                </div>

                <div>
                    <h4 class="mb-1 fw-bold">
                        ကုမ္ပဏီအကောင့်များ
                    </h4>

                    <p class="text-muted mb-0">
                        ကုမ္ပဏီများ၏ Account နှင့် လုပ်ငန်းအချက်အလက်များကို
                        စီမံခန့်ခွဲနိုင်ပါသည်။
                    </p>
                </div>
            </div>

            <div class="buyer-count">
                <i class="ti ti-users"></i>
                <span>{{ count($buyerList) }} ဦး</span>
            </div>

        </div>


        {{-- =========================
        BUYER LIST
    ========================== --}}
        <div class="row g-4">

            @forelse ($buyerList as $index => $item)
                <div class="col-12 col-md-6 col-xl-4">

                    <div class="buyer-card" style="--delay: {{ $index * 0.08 }}s">

                        {{-- Decorative Background --}}
                        <div class="buyer-bg-circle circle-one"></div>
                        <div class="buyer-bg-circle circle-two"></div>


                        {{-- =========================
                        CARD TOP
                    ========================== --}}
                        <div class="buyer-card-top">

                            <div class="buyer-avatar">

                                @if (!empty($item->image))
                                    <img src="{{ asset('storage/' . $item->image) }}" alt="Buyer">
                                @else
                                    <i class="ti ti-building-bank"></i>
                                @endif

                            </div>

                            <div class="buyer-main-info">

                                <h5 class="mb-1">
                                    {{ $item->business_name ?? 'ဝယ်ယူသူ' }}
                                </h5>

                                <span class="buyer-type">
                                    <i class="ti ti-building-bank"></i>
                                    Buyer Account
                                </span>

                            </div>

                            {{-- Status Badge --}}
                            @php

                                $statusMap = [
                                    'pending' => [
                                        'text' => 'စောင့်ဆိုင်းနေသည်',
                                        'class' => 'status-pending',
                                    ],

                                    'active' => [
                                        'text' => 'အသုံးပြုနေသည်',
                                        'class' => 'status-active',
                                    ],

                                    'approved' => [
                                        'text' => 'အတည်ပြုထားသည်',
                                        'class' => 'status-approved',
                                    ],

                                    'suspended' => [
                                        'text' => 'ယာယီရပ်ဆိုင်းထားသည်',
                                        'class' => 'status-suspended',
                                    ],

                                    'rejected' => [
                                        'text' => 'ပယ်ချထားသည်',
                                        'class' => 'status-rejected',
                                    ],

                                    'closed' => [
                                        'text' => 'ပိတ်ထားသည်',
                                        'class' => 'status-closed',
                                    ],
                                ];

                                $currentStatus = strtolower($item->status ?? 'pending');

                            @endphp

                            <div
                                class="buyer-status-badge
                            {{ $statusMap[$currentStatus]['class'] ?? 'status-pending' }}">

                                <span class="status-dot"></span>

                                {{ $statusMap[$currentStatus]['text'] ?? 'စောင့်ဆိုင်းနေသည်' }}

                            </div>

                        </div>


                        {{-- =========================
                        BUSINESS INFO
                    ========================== --}}
                        <div class="buyer-business-box">

                            <div class="business-icon">
                                <i class="ti ti-briefcase"></i>
                            </div>

                            <div>

                                <span>
                                    လုပ်ငန်းအမည်
                                </span>

                                <strong>
                                    {{ $item->business_name ?? '-' }}
                                </strong>

                            </div>

                        </div>


                        {{-- =========================
                        INFORMATION GRID
                    ========================== --}}
                        <div class="buyer-info-grid">

                            {{-- Owner --}}
                            <div class="buyer-info-item">

                                <div class="info-icon owner-icon">
                                    <i class="ti ti-building-bank"></i>
                                </div>

                                <div>

                                    <small>
                                        ကုမ္ပဏီအမည်
                                    </small>

                                    <strong>
                                        {{ $item->name ?? '-' }}
                                    </strong>

                                </div>

                            </div>


                            {{-- Phone --}}
                            <div class="buyer-info-item">

                                <div class="info-icon phone-icon">
                                    <i class="ti ti-phone"></i>
                                </div>

                                <div>

                                    <small>
                                        ဖုန်းနံပါတ်
                                    </small>

                                    <strong>
                                        {{ $item->phone ?: 'မရှိပါ' }}
                                    </strong>

                                </div>

                            </div>


                            {{-- Email --}}
                            <div class="buyer-info-item">

                                <div class="info-icon email-icon">
                                    <i class="ti ti-mail"></i>
                                </div>

                                <div>

                                    <small>
                                        Email
                                    </small>

                                    <strong class="text-truncate d-block">
                                        {{ $item->email ?? '-' }}
                                    </strong>

                                </div>

                            </div>


                            {{-- License --}}
                            <div class="buyer-info-item">

                                <div class="info-icon license-icon">
                                    <i class="ti ti-id"></i>
                                </div>

                                <div>

                                    <small>
                                        License No
                                    </small>

                                    <strong>
                                        {{ $item->license_no ?? '-' }}
                                    </strong>

                                </div>

                            </div>

                        </div>


                        {{-- =========================
                        LOCATION
                    ========================== --}}
                        <div class="buyer-location">

                            <div class="location-icon">
                                <i class="ti ti-map-pin"></i>
                            </div>

                            <div>

                                <small>
                                    လုပ်ငန်းတည်နေရာ
                                </small>

                                <p>
                                    {{ $item->township ?? '-' }},
                                    {{ $item->state_region ?? '-' }}
                                </p>

                            </div>

                        </div>


                        {{-- =========================
                        STATUS CONTROL
                    ========================== --}}
                        <div class="buyer-status-control">

                            <div class="status-control-title">

                                <span>
                                    <i class="ti ti-shield-check"></i>
                                    Account Status
                                </span>

                            </div>

                            <select class="form-select buyer-status-select status-{{ $currentStatus }}"
                                data-id="{{ $item->id }}">

                                <option value="pending" {{ $currentStatus == 'pending' ? 'selected' : '' }}>
                                    စောင့်ဆိုင်းနေသည်
                                </option>

                                <option value="active" {{ $currentStatus == 'active' ? 'selected' : '' }}>
                                    အသုံးပြုနေသည်
                                </option>

                                <option value="approved" {{ $currentStatus == 'approved' ? 'selected' : '' }}>
                                    အတည်ပြုထားသည်
                                </option>

                                <option value="suspended" {{ $currentStatus == 'suspended' ? 'selected' : '' }}>
                                    ယာယီရပ်ဆိုင်းထားသည်
                                </option>

                                <option value="rejected" {{ $currentStatus == 'rejected' ? 'selected' : '' }}>
                                    ပယ်ချထားသည်
                                </option>

                                <option value="closed" {{ $currentStatus == 'closed' ? 'selected' : '' }}>
                                    ပိတ်ထားသည်
                                </option>

                            </select>

                        </div>


                        {{-- =========================
                        ACTION BUTTONS
                    ========================== --}}
                        <div class="buyer-actions">

                            {{-- Account Detail  --}}
                            <a href="{{ route('buyer#accountDetail', $item->user_id) }}"
                                class="buyer-action primary-action">

                                <i class="ti ti-user-search"></i>

                                <span>
                                    အကောင့်အသေးစိတ်
                                </span>

                                <i class="ti ti-arrow-right arrow-icon"></i>

                            </a>


                            {{-- Buyer Orders  --}}
                            <a href="{{ route('buyer#orderList', $item->id) }}" class="buyer-action secondary-action">

                                <i class="ti ti-shopping-cart"></i>

                                <span>
                                    ဝယ်ယူမှုများ
                                </span>

                                <i class="ti ti-arrow-right arrow-icon"></i>

                            </a>

                        </div>

                    </div>

                </div>

            @empty

                {{-- =========================
                EMPTY STATE
            ========================== --}}
                <div class="col-12">

                    <div class="buyer-empty">

                        <div class="empty-animation">

                            <div class="empty-circle">
                                <i class="ti ti-shopping-cart-off"></i>
                            </div>

                        </div>

                        <h5>
                            ဝယ်ယူသူ Account မရှိသေးပါ
                        </h5>

                        <p>
                            လက်ရှိတွင် စီမံခန့်ခွဲရန်
                            ဝယ်ယူသူ Account မရှိသေးပါ။
                        </p>

                    </div>

                </div>
            @endforelse

        </div>

    </div>
@endsection
@section('MapJS')
    {{-- =========================================================
    JAVASCRIPT
========================================================= --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /*
            |--------------------------------------------------------------------------
            | Status Select Visual Update
            |--------------------------------------------------------------------------
            */

            document.querySelectorAll('.buyer-status-select')
                .forEach(function(select) {

                    select.addEventListener('change', function() {

                        const buyerId = this.dataset.id;
                        const status = this.value;

                        fetch("{{ route('buyer#changeStatus') }}", {

                                method: "POST",

                                headers: {
                                    "Content-Type": "application/json",
                                    "X-CSRF-TOKEN": document.querySelector(
                                        'meta[name="csrf-token"]'
                                    ).getAttribute('content'),

                                    "Accept": "application/json"
                                },

                                body: JSON.stringify({
                                    id: buyerId,
                                    status: status
                                })

                            })
                            .then(response => response.json())

                            .then(data => {

                                if (data.success) {

                                    alert(data.message);

                                }

                            })

                            .catch(error => {

                                console.error(error);

                                alert(
                                    'Status ပြောင်းလဲရာတွင် အမှားတစ်ခု ဖြစ်ပေါ်နေပါသည်။'
                                );

                            });

                    });

                });


            /*
            |--------------------------------------------------------------------------
            | Card Mouse Move Effect
            |--------------------------------------------------------------------------
            */

            document.querySelectorAll('.buyer-card')
                .forEach(function(card) {

                    card.addEventListener('mousemove', function(e) {

                        const rect = card.getBoundingClientRect();

                        const x =
                            e.clientX - rect.left;

                        const y =
                            e.clientY - rect.top;

                        const rotateX =
                            ((y / rect.height) - 0.5) * -2;

                        const rotateY =
                            ((x / rect.width) - 0.5) * 2;

                        card.style.transform =
                            `translateY(-9px)
                         perspective(900px)
                         rotateX(${rotateX}deg)
                         rotateY(${rotateY}deg)`;

                    });


                    card.addEventListener('mouseleave', function() {

                        card.style.transform =
                            '';

                    });

                });

        });
    </script>
@endsection
