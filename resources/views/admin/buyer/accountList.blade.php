@extends('admin.layout.main')
@section('css')
    {{-- =========================================================
    CSS
========================================================= --}}
    <style>
        /* ========================================
                PAGE HEADER
            ======================================== */

        .buyer-page-header {

            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 22px 26px;

            border-radius: 20px;

            background:
                linear-gradient(135deg,
                    #ffffff 0%,
                    #f8faff 50%,
                    #eef4ff 100%);

            border: 1px solid #e5eaf3;

            box-shadow:
                0 8px 30px rgba(35, 54, 80, 0.06);

        }


        .buyer-page-header>div:first-child {

            display: flex;
            align-items: center;
            gap: 15px;

        }


        .buyer-title-icon {

            width: 52px;
            height: 52px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 16px;

            color: white;

            font-size: 25px;

            background:
                linear-gradient(135deg,
                    #667eea,
                    #764ba2);

            box-shadow:
                0 8px 20px rgba(102, 126, 234, .25);

        }


        .buyer-count {

            display: flex;
            align-items: center;
            gap: 8px;

            padding: 10px 16px;

            border-radius: 30px;

            background: #fff;

            border: 1px solid #e5eaf3;

            color: #596780;

            font-weight: 600;

        }


        /* ========================================
                BUYER CARD
            ======================================== */

        .buyer-card {

            position: relative;

            overflow: hidden;

            min-height: 100%;

            padding: 22px;

            border-radius: 24px;

            background: rgba(255, 255, 255, .92);

            border: 1px solid rgba(225, 231, 241, .9);

            box-shadow:
                0 10px 30px rgba(30, 45, 70, .07);

            transition:
                transform .35s ease,
                box-shadow .35s ease,
                border-color .35s ease;

            animation: buyerCardIn .65s ease both;

            animation-delay: var(--delay);

        }


        .buyer-card:hover {

            transform: translateY(-9px);

            border-color: rgba(102, 126, 234, .35);

            box-shadow:
                0 22px 50px rgba(50, 70, 120, .15);

        }


        @keyframes buyerCardIn {

            from {

                opacity: 0;

                transform:
                    translateY(25px) scale(.97);

            }

            to {

                opacity: 1;

                transform:
                    translateY(0) scale(1);

            }

        }


        /* ========================================
                DECORATIVE CIRCLES
            ======================================== */

        .buyer-bg-circle {

            position: absolute;

            border-radius: 50%;

            pointer-events: none;

            transition: transform .6s ease;

        }


        .circle-one {

            width: 150px;
            height: 150px;

            right: -75px;
            top: -75px;

            background:
                linear-gradient(135deg,
                    rgba(102, 126, 234, .12),
                    rgba(118, 75, 162, .04));

        }


        .circle-two {

            width: 100px;
            height: 100px;

            left: -50px;
            bottom: -50px;

            background:
                linear-gradient(135deg,
                    rgba(0, 198, 255, .08),
                    rgba(0, 114, 255, .03));

        }


        .buyer-card:hover .circle-one {

            transform: scale(1.3);

        }


        .buyer-card:hover .circle-two {

            transform: scale(1.2);

        }


        /* ========================================
                CARD TOP
            ======================================== */

        .buyer-card-top {

            position: relative;

            z-index: 2;

            display: flex;
            align-items: center;

            gap: 13px;

            margin-bottom: 20px;

        }


        .buyer-avatar {

            width: 58px;
            height: 58px;

            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;

            overflow: hidden;

            border-radius: 18px;

            color: #fff;

            font-size: 25px;

            background:
                linear-gradient(135deg,
                    #667eea,
                    #764ba2);

            box-shadow:
                0 8px 20px rgba(102, 126, 234, .25);

            transition: transform .35s ease;

        }


        .buyer-card:hover .buyer-avatar {

            transform:
                rotate(-5deg) scale(1.08);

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

            font-size: 16px;

            font-weight: 700;

            color: #26344d;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

        }


        .buyer-type {

            display: inline-flex;

            align-items: center;

            gap: 4px;

            font-size: 12px;

            color: #7a879d;

        }


        /* ========================================
                STATUS BADGE
            ======================================== */

        .buyer-status-badge {

            position: absolute;

            top: -2px;
            right: 0;

            display: flex;
            align-items: center;

            gap: 5px;

            padding: 5px 9px;

            border-radius: 20px;

            font-size: 10px;

            font-weight: 700;

            white-space: nowrap;

        }


        .status-dot {

            width: 6px;
            height: 6px;

            border-radius: 50%;

            background: currentColor;

        }


        .status-pending {

            color: #a66a00;
            background: #fff4d6;

        }


        .status-active,
        .status-approved {

            color: #16834c;
            background: #e5f8ee;

        }


        .status-suspended {

            color: #a45b00;
            background: #fff0dc;

        }


        .status-rejected {

            color: #c63838;
            background: #ffe9e9;

        }


        .status-closed {

            color: #697386;
            background: #edf0f4;

        }


        /* ========================================
                BUSINESS BOX
            ======================================== */

        .buyer-business-box {

            position: relative;
            z-index: 2;

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 13px;

            margin-bottom: 18px;

            border-radius: 15px;

            background:
                linear-gradient(135deg,
                    #f5f7ff,
                    #f9f6ff);

            border: 1px solid #eceafd;

            transition: all .3s ease;

        }


        .buyer-card:hover .buyer-business-box {

            transform: translateX(3px);

            background:
                linear-gradient(135deg,
                    #eef2ff,
                    #f5edff);

        }


        .business-icon {

            width: 38px;
            height: 38px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 11px;

            color: #667eea;

            background: #fff;

            font-size: 18px;

        }


        .buyer-business-box span {

            display: block;

            font-size: 11px;

            color: #8792a7;

            margin-bottom: 2px;

        }


        .buyer-business-box strong {

            display: block;

            font-size: 13px;

            color: #35415a;

        }


        /* ========================================
                INFO GRID
            ======================================== */

        .buyer-info-grid {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 10px;

            margin-bottom: 16px;

        }


        .buyer-info-item {

            display: flex;

            align-items: center;

            gap: 9px;

            min-width: 0;

            padding: 10px;

            border-radius: 13px;

            background: #fafbfc;

            transition: all .3s ease;

        }


        .buyer-info-item:hover {

            background: #f3f5fb;

            transform: translateY(-2px);

        }


        .info-icon {

            width: 31px;
            height: 31px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 9px;

            font-size: 15px;

        }


        .owner-icon {

            color: #667eea;
            background: #ecefff;

        }


        .phone-icon {

            color: #16a36a;
            background: #e5f8ef;

        }


        .email-icon {

            color: #e06b00;
            background: #fff1df;

        }


        .license-icon {

            color: #9257c7;
            background: #f3eaff;

        }


        .buyer-info-item small {

            display: block;

            font-size: 10px;

            color: #929bad;

            margin-bottom: 2px;

        }


        .buyer-info-item strong {

            display: block;

            font-size: 11px;

            color: #37435a;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

        }


        /* ========================================
                LOCATION
            ======================================== */

        .buyer-location {

            display: flex;

            align-items: center;

            gap: 10px;

            padding: 11px 12px;

            margin-bottom: 17px;

            border-radius: 13px;

            background:
                linear-gradient(90deg,
                    #f5fbff,
                    #f8fbff);

            border: 1px solid #e8f1f8;

        }


        .location-icon {

            width: 34px;
            height: 34px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 10px;

            color: #0d8fdc;

            background: #e5f5ff;

            font-size: 17px;

        }


        .buyer-location small {

            display: block;

            color: #8b96a8;

            font-size: 10px;

        }


        .buyer-location p {

            margin: 2px 0 0;

            color: #405069;

            font-size: 12px;

            font-weight: 600;

        }


        /* ========================================
                STATUS CONTROL
            ======================================== */

        .buyer-status-control {

            padding: 12px;

            margin-bottom: 15px;

            border-radius: 15px;

            background: #f8f9fb;

            border: 1px solid #edf0f4;

        }


        .status-control-title {

            margin-bottom: 7px;

            font-size: 11px;

            font-weight: 700;

            color: #69758a;

        }


        .status-control-title span {

            display: flex;

            align-items: center;

            gap: 5px;

        }


        .status-control-title i {

            font-size: 15px;

        }


        .buyer-status-select {

            height: 38px;

            border: 1px solid #dfe4ec;

            border-radius: 10px;

            font-size: 12px;

            font-weight: 600;

            color: #4d5970;

            background-color: #fff;

            cursor: pointer;

            transition: all .25s ease;

        }


        .buyer-status-select:hover,
        .buyer-status-select:focus {

            border-color: #667eea;

            box-shadow:
                0 0 0 3px rgba(102, 126, 234, .08);

        }


        /* ========================================
                ACTION BUTTONS
            ======================================== */

        .buyer-actions {

            position: relative;

            z-index: 3;

            display: flex;

            flex-direction: column;

            gap: 8px;

        }


        .buyer-action {

            display: flex;

            align-items: center;

            gap: 9px;

            padding: 11px 13px;

            border-radius: 12px;

            text-decoration: none;

            font-size: 12px;

            font-weight: 700;

            transition:
                transform .3s ease,
                box-shadow .3s ease,
                background .3s ease;

        }


        .buyer-action .arrow-icon {

            margin-left: auto;

            transition: transform .3s ease;

        }


        .buyer-action:hover .arrow-icon {

            transform: translateX(4px);

        }


        .primary-action {

            color: #fff;

            background:
                linear-gradient(135deg,
                    #667eea,
                    #764ba2);

            box-shadow:
                0 6px 15px rgba(102, 126, 234, .18);

        }


        .primary-action:hover {

            color: #fff;

            transform: translateX(3px);

            box-shadow:
                0 10px 22px rgba(102, 126, 234, .28);

        }


        .secondary-action {

            color: #536079;

            background: #f4f6f9;

            border: 1px solid #e9edf2;

        }


        .secondary-action:hover {

            color: #667eea;

            transform: translateX(3px);

            background: #eef1ff;

            border-color: #dce1ff;

        }


        /* ========================================
                EMPTY STATE
            ======================================== */

        .buyer-empty {

            padding: 70px 20px;

            text-align: center;

            border-radius: 24px;

            background:
                linear-gradient(135deg,
                    #fafbff,
                    #f5f7fc);

            border: 1px dashed #d9deea;

        }


        .empty-animation {

            display: flex;

            justify-content: center;

            margin-bottom: 18px;

        }


        .empty-circle {

            width: 82px;
            height: 82px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            color: #667eea;

            font-size: 32px;

            background:
                linear-gradient(135deg,
                    #eef1ff,
                    #f5edff);

            animation: emptyFloat 2.5s ease-in-out infinite;

        }


        @keyframes emptyFloat {

            0%,
            100% {

                transform: translateY(0);

            }

            50% {

                transform: translateY(-8px);

            }

        }


        .buyer-empty h5 {

            color: #3e4a61;

            font-weight: 700;

        }


        .buyer-empty p {

            color: #8b95a7;

            font-size: 13px;

            margin-bottom: 0;

        }


        /* ========================================
                RESPONSIVE
            ======================================== */

        @media (max-width: 575px) {

            .buyer-page-header {

                align-items: flex-start;

                gap: 15px;

                flex-direction: column;

            }


            .buyer-count {

                width: 100%;

                justify-content: center;

            }


            .buyer-card {

                padding: 18px;

            }


            .buyer-info-grid {

                grid-template-columns: 1fr;

            }


            .buyer-status-badge {

                position: static;

                margin-left: auto;

            }

        }
    </style>
@endsection
@section('content')
    {{-- =========================================================
    ADMIN - BUYER ACCOUNT LIST
========================================================= --}}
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
                            <a href="{{ route('buyer#accountDetail', $item->user_id) }}" class="buyer-action primary-action">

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
