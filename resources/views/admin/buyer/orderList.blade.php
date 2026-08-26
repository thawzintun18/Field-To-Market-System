@extends('admin.layout.main')
@section('css')
<style>

    /* =========================================================
    ORDER PAGE HEADER
    ========================================================= */

    .order-page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 24px 28px;

    border-radius: 22px;

    background:
    linear-gradient(
    120deg,
    #172554,
    #1e3a8a 55%,
    #312e81
    );

    color: #fff;

    box-shadow:
    0 15px 35px rgba(30, 58, 138, .18);

    position: relative;
    overflow: hidden;
    }


    .order-page-header::after {
    content: "";

    position: absolute;

    width: 220px;
    height: 220px;

    right: -70px;
    top: -110px;

    border-radius: 50%;

    background: rgba(255,255,255,.08);
    }


    .order-header-left {
    display: flex;
    align-items: center;
    gap: 16px;

    position: relative;
    z-index: 2;
    }


    .order-header-icon {
    width: 58px;
    height: 58px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 17px;

    background: rgba(255,255,255,.14);

    border: 1px solid rgba(255,255,255,.2);

    font-size: 27px;

    backdrop-filter: blur(10px);
    }


    .order-header-left h4 {
    font-weight: 700;
    }


    .order-header-left p {
    color: rgba(255,255,255,.72);

    font-size: 13px;
    }


    .order-header-stat {
    position: relative;
    z-index: 2;

    min-width: 100px;

    text-align: center;

    padding: 10px 18px;

    border-radius: 15px;

    background: rgba(255,255,255,.11);

    border: 1px solid rgba(255,255,255,.15);
    }


    .order-header-stat span,
    .order-header-stat small {
    display: block;

    font-size: 10px;

    color: rgba(255,255,255,.65);
    }


    .order-header-stat strong {
    display: block;

    font-size: 25px;
    }


    /* =========================================================
    SUMMARY
    ========================================================= */

    .order-summary {
    display: flex;
    align-items: center;

    gap: 13px;

    padding: 17px;

    min-height: 100px;

    border-radius: 18px;

    background: #fff;

    border: 1px solid #e8ecf2;

    box-shadow:
    0 8px 24px rgba(35,45,70,.05);

    transition:
    transform .3s ease,
    box-shadow .3s ease;
    }


    .order-summary:hover {
    transform: translateY(-5px);

    box-shadow:
    0 15px 32px rgba(35,45,70,.10);
    }


    .summary-symbol {
    width: 45px;
    height: 45px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    border-radius: 14px;

    font-size: 21px;
    }


    .order-summary span {
    display: block;

    color: #7e899c;

    font-size: 11px;
    }


    .order-summary strong {
    display: block;

    font-size: 22px;

    color: #26344c;
    }


    .order-summary small {
    color: #a0a8b7;

    font-size: 9px;
    }


    .order-summary.total .summary-symbol {
    color: #4f46e5;
    background: #eef0ff;
    }


    .order-summary.pending .summary-symbol {
    color: #d58a00;
    background: #fff4d9;
    }


    .order-summary.approved .summary-symbol {
    color: #15945b;
    background: #e7f8ef;
    }


    .order-summary.completed .summary-symbol {
    color: #0788b8;
    background: #e4f7fc;
    }


    /* =========================================================
    FILTER
    ========================================================= */

    .order-filter-box {
    padding: 18px;

    border-radius: 18px;

    background: #fff;

    border: 1px solid #e8ecf2;

    box-shadow:
    0 7px 22px rgba(35,45,70,.04);
    }


    .filter-label {
    display: block;

    margin-bottom: 6px;

    color: #657187;

    font-size: 11px;

    font-weight: 700;
    }


    .search-wrapper {
    position: relative;
    }


    .search-wrapper i {
    position: absolute;

    left: 13px;
    top: 50%;

    transform: translateY(-50%);

    color: #929caf;
    }


    .search-wrapper input {
    padding-left: 38px;
    }


    .order-filter-box .form-control,
    .order-filter-box .form-select {
    height: 40px;

    border-radius: 10px;

    border-color: #e0e5ec;

    font-size: 12px;
    }


    .order-filter-btn {
    height: 40px;

    border-radius: 10px;

    color: #fff;

    background:
    linear-gradient(
    135deg,
    #4f46e5,
    #6366f1
    );

    border: none;

    font-size: 12px;

    font-weight: 600;
    }


    .order-reset-btn {
    height: 40px;

    border-radius: 10px;

    background: #f3f5f8;

    color: #68758a;

    font-size: 12px;

    border: 1px solid #e5e8ed;
    }


    /* =========================================================
    ORDER CARD
    ========================================================= */

    .order-card {
    position: relative;

    height: 100%;

    padding: 20px;

    border-radius: 21px;

    background: #fff;

    border: 1px solid #e7ebf1;

    box-shadow:
    0 9px 27px rgba(27,42,70,.055);

    overflow: hidden;

    animation: orderCardIn .6s ease both;

    animation-delay: var(--order-delay);

    transition:
    transform .35s ease,
    box-shadow .35s ease,
    border-color .35s ease;
    }


    .order-card::before {
    content: "";

    position: absolute;

    top: 0;
    left: 0;

    width: 100%;
    height: 4px;

    background:
    linear-gradient(
    90deg,
    #4f46e5,
    #06b6d4
    );
    }


    .order-card:hover {
    transform: translateY(-8px);

    border-color: #d9ddff;

    box-shadow:
    0 22px 48px rgba(43,55,100,.13);
    }


    @keyframes orderCardIn {

    from {
    opacity: 0;

    transform:
    translateY(25px)
    scale(.97);
    }

    to {
    opacity: 1;

    transform:
    translateY(0)
    scale(1);
    }
    }


    /* =========================================================
    ORDER HEADER
    ========================================================= */

    .order-card-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;

    gap: 10px;

    margin-bottom: 17px;
    }


    .order-number-label {
    display: block;

    color: #a1a9b8;

    font-size: 9px;

    letter-spacing: 1px;

    font-weight: 800;
    }


    .order-card-header h5 {
    margin: 3px 0 0;

    color: #26344c;

    font-size: 16px;

    font-weight: 800;
    }


    .order-status {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 6px 9px;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

    white-space: nowrap;
    }


    .order-status-pending {
    color: #a66c00;

    background: #fff3d3;
    }


    .order-status-approved,
    .order-status-accepted {
    color: #138453;

    background: #e4f8ed;
    }


    .order-status-completed {
    color: #087c9f;

    background: #e1f6fb;
    }


    .order-status-rejected {
    color: #c53838;

    background: #ffe8e8;
    }


    .order-status-cancelled {
    color: #707989;

    background: #edf0f3;
    }


    /* =========================================================
    BUYER
    ========================================================= */

    .order-buyer {
    display: flex;

    align-items: center;

    gap: 11px;

    margin-bottom: 15px;
    }


    .buyer-mini-avatar {
    width: 43px;
    height: 43px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 13px;

    color: #4f46e5;

    background:
    linear-gradient(
    135deg,
    #eef0ff,
    #f1eaff
    );

    font-size: 20px;
    }


    .order-buyer small {
    display: block;

    color: #9aa3b2;

    font-size: 9px;
    }


    .order-buyer strong {
    display: block;

    color: #39455c;

    font-size: 12px;
    }


    .order-buyer span {
    color: #8993a4;

    font-size: 9px;
    }


    /* =========================================================
    CROP
    ========================================================= */

    .crop-highlight {
    display: flex;

    align-items: center;

    gap: 11px;

    padding: 13px;

    margin-bottom: 15px;

    border-radius: 15px;

    background:
    linear-gradient(
    120deg,
    #f0fdf4,
    #ecfeff
    );

    border: 1px solid #dff3eb;

    transition: .3s ease;
    }


    .order-card:hover .crop-highlight {
    transform: translateX(3px);
    }


    .crop-icon {
    width: 40px;
    height: 40px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 12px;

    color: #16965a;

    background: #fff;

    font-size: 20px;
    }


    .crop-highlight small {
    display: block;

    color: #7d9288;

    font-size: 9px;
    }


    .crop-highlight h5 {
    margin: 2px 0 0;

    color: #315c48;

    font-size: 14px;

    font-weight: 800;
    }


    /* =========================================================
    QUANTITY
    ========================================================= */

    .quantity-section {
    padding: 13px;

    margin-bottom: 15px;

    border-radius: 14px;

    background: #f8f9fc;
    }


    .quantity-top {
    display: flex;

    align-items: center;
    justify-content: space-between;

    margin-bottom: 9px;
    }


    .quantity-top span {
    color: #7e899a;

    font-size: 10px;
    }


    .quantity-top strong {
    color: #34425a;

    font-size: 13px;
    }


    .quantity-bar {
    width: 100%;

    height: 6px;

    overflow: hidden;

    border-radius: 10px;

    background: #e7eaf0;
    }


    .quantity-progress {
    height: 100%;

    border-radius: inherit;

    background:
    linear-gradient(
    90deg,
    #4f46e5,
    #06b6d4
    );

    animation: progressGrow 1.2s ease;
    }


    @keyframes progressGrow {

    from {
    width: 0 !important;
    }

    }


    .quantity-caption {
    margin-top: 6px;

    color: #a1a9b7;

    font-size: 8px;
    }


    /* =========================================================
    REQUIREMENT
    ========================================================= */

    .requirement-grid {
    display: grid;

    grid-template-columns: 1fr 1fr;

    gap: 9px;

    margin-bottom: 14px;
    }


    .requirement-box {
    display: flex;

    align-items: center;

    gap: 8px;

    padding: 10px;

    border-radius: 12px;

    background: #fafbfc;

    border: 1px solid #edf0f4;
    }


    .requirement-icon {
    width: 30px;
    height: 30px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 9px;

    font-size: 14px;
    }


    .requirement-icon.price {
    color: #0d8d60;

    background: #e6f8ef;
    }


    .requirement-icon.quality {
    color: #c78300;

    background: #fff3d8;
    }


    .requirement-box small {
    display: block;

    color: #929bab;

    font-size: 8px;
    }


    .requirement-box strong {
    display: block;

    color: #414d63;

    font-size: 10px;

    margin-top: 2px;
    }


    /* =========================================================
    LOCATION
    ========================================================= */

    .delivery-location {
    display: flex;

    gap: 10px;

    padding: 11px;

    margin-bottom: 12px;

    border-radius: 13px;

    background: #f7faff;

    border: 1px solid #e6edf8;
    }


    .location-pin {
    width: 32px;
    height: 32px;

    display: flex;
    align-items: center;
    justify-content: center;

    flex-shrink: 0;

    color: #1689c3;

    background: #e4f5ff;

    border-radius: 9px;
    }


    .delivery-location small {
    display: block;

    color: #929caf;

    font-size: 8px;
    }


    .delivery-location p {
    margin: 2px 0;

    color: #43516a;

    font-size: 10px;

    font-weight: 700;
    }


    .delivery-location span {
    display: block;

    color: #8b95a5;

    font-size: 9px;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;
    }


    /* =========================================================
    DATE
    ========================================================= */

    .needed-date {
    display: flex;

    align-items: center;

    gap: 10px;

    padding: 10px;

    margin-bottom: 14px;

    border-radius: 12px;

    background: #fff9ed;

    border: 1px solid #f7ecd1;
    }


    .date-icon {
    width: 33px;
    height: 33px;

    display: flex;
    align-items: center;
    justify-content: center;

    border-radius: 9px;

    color: #c67a00;

    background: #fff;

    font-size: 16px;
    }


    .needed-date small {
    display: block;

    color: #a08e70;

    font-size: 8px;
    }


    .needed-date strong {
    display: block;

    color: #665333;

    font-size: 11px;
    }


    .date-arrow {
    margin-left: auto;

    color: #c9b997;
    }


    /* =========================================================
    ACTIONS
    ========================================================= */

    .order-actions {
    display: flex;

    gap: 8px;
    }


    .order-detail-btn {
    flex: 1;

    display: flex;

    align-items: center;
    justify-content: center;

    gap: 7px;

    padding: 10px;

    border-radius: 11px;

    text-decoration: none;

    color: #fff;

    background:
    linear-gradient(
    135deg,
    #4f46e5,
    #6366f1
    );

    font-size: 10px;

    font-weight: 700;

    transition: .3s ease;
    }


    .order-detail-btn:hover {
    color: #fff;

    transform: translateY(-2px);

    box-shadow:
    0 8px 18px rgba(79,70,229,.25);
    }


    .order-edit-btn {
    width: 40px;

    display: flex;

    align-items: center;
    justify-content: center;

    border-radius: 11px;

    color: #68758b;

    background: #f2f4f7;

    text-decoration: none;

    transition: .3s ease;
    }


    .order-edit-btn:hover {
    color: #4f46e5;

    background: #eceeff;

    transform: translateY(-2px);
    }


    /* =========================================================
    EMPTY
    ========================================================= */

    .order-empty {
    padding: 75px 20px;

    text-align: center;

    border-radius: 22px;

    background:
    linear-gradient(
    135deg,
    #fafbff,
    #f5f7fb
    );

    border: 1px dashed #d8deea;
    }


    .empty-order-icon {
    width: 82px;
    height: 82px;

    display: flex;
    align-items: center;
    justify-content: center;

    margin: 0 auto 18px;

    border-radius: 24px;

    color: #6366f1;

    background: #eef0ff;

    font-size: 33px;

    animation: emptyOrderFloat 2.5s infinite ease-in-out;
    }


    @keyframes emptyOrderFloat {

    0%, 100% {
    transform: translateY(0);
    }

    50% {
    transform: translateY(-8px);
    }

    }


    .order-empty h5 {
    color: #3e4a61;

    font-weight: 700;
    }


    .order-empty p {
    color: #919aaa;

    font-size: 12px;
    }


    /* =========================================================
    RESPONSIVE
    ========================================================= */

    @media (max-width: 767px) {

    .order-page-header {
    flex-direction: column;

    align-items: flex-start;

    gap: 15px;
    }


    .order-header-stat {
    width: 100%;
    }

    }


    @media (max-width: 480px) {

    .order-card {
    padding: 16px;
    }


    .requirement-grid {
    grid-template-columns: 1fr;
    }


    .order-status {
    font-size: 8px;
    }

    }

</style>
@endsection
@section('content')
    {{-- =========================================================
        ADMIN - BUYER ORDER LIST
    ========================================================= --}}

    <div class="container-fluid py-4">


        {{-- =====================================================
            PAGE HEADER
        ====================================================== --}}

        <div class="order-page-header mb-4">

            <div class="order-header-left">

                <div class="order-header-icon">
                    <i class="ti ti-file-invoice"></i>
                </div>

                <div>

                    <h4 class="mb-1">
                        ဝယ်ယူရန်တောင်းဆိုချက်များ
                    </h4>

                    <p class="mb-0">
                        Buyer များ၏ သီးနှံဝယ်ယူရန် လိုအပ်ချက်များကို
                        စီမံခန့်ခွဲနိုင်ပါသည်။
                    </p>

                </div>

            </div>


            <div class="order-header-stat">

                <span>
                    စုစုပေါင်း
                </span>

                <strong>
                    {{ $totalOrders }}
                </strong>

                <small>
                    Orders
                </small>

            </div>

        </div>



        {{-- =====================================================
            SUMMARY
        ====================================================== --}}

        <div class="row g-3 mb-4">

            {{-- Total --}}
            <div class="col-12 col-sm-6 col-xl-3">

                <div class="order-summary total">

                    <div class="summary-symbol">
                        <i class="ti ti-files"></i>
                    </div>

                    <div>

                        <span>
                            စုစုပေါင်း
                        </span>

                        <strong>
                            {{ $totalOrders }}
                        </strong>

                        <small>
                            ဝယ်ယူရန်တောင်းဆိုချက်
                        </small>

                    </div>

                </div>

            </div>


            {{-- Pending --}}
            <div class="col-12 col-sm-6 col-xl-3">

                <div class="order-summary pending">

                    <div class="summary-symbol">
                        <i class="ti ti-clock"></i>
                    </div>

                    <div>

                        <span>
                            စောင့်ဆိုင်းနေသည်
                        </span>

                        <strong>
                            {{ $pendingOrders }}
                        </strong>

                        <small>
                            Pending Orders
                        </small>

                    </div>

                </div>

            </div>


            {{-- Approved --}}
            <div class="col-12 col-sm-6 col-xl-3">

                <div class="order-summary approved">

                    <div class="summary-symbol">
                        <i class="ti ti-circle-check"></i>
                    </div>

                    <div>

                        <span>
                            အတည်ပြုထားသည်
                        </span>

                        <strong>
                            {{ $approvedOrders }}
                        </strong>

                        <small>
                            Approved Orders
                        </small>

                    </div>

                </div>

            </div>


            {{-- Completed --}}
            <div class="col-12 col-sm-6 col-xl-3">

                <div class="order-summary completed">

                    <div class="summary-symbol">
                        <i class="ti ti-package"></i>
                    </div>

                    <div>

                        <span>
                            ပြီးစီးပြီး
                        </span>

                        <strong>
                            {{ $completedOrders }}
                        </strong>

                        <small>
                            Completed Orders
                        </small>

                    </div>

                </div>

            </div>

        </div>



        {{-- =====================================================
            SEARCH + FILTER
        ====================================================== --}}

        <div class="order-filter-box mb-4">

            <form method="GET">

                <div class="row g-3 align-items-end">

                    {{-- Search --}}
                    <div class="col-lg-5">

                        <label class="filter-label">
                            ရှာဖွေရန်
                        </label>

                        <div class="search-wrapper">

                            <i class="ti ti-search"></i>

                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="Buyer / သီးနှံ / မြို့နယ် ရှာရန်...">

                        </div>

                    </div>


                    {{-- Status --}}
                    <div class="col-lg-3">

                        <label class="filter-label">
                            Status
                        </label>

                        <select name="status" class="form-select">

                            <option value="">
                                Status အားလုံး
                            </option>

                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                စောင့်ဆိုင်းနေသည်
                            </option>

                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                အတည်ပြုထားသည်
                            </option>

                            <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>
                                လက်ခံထားသည်
                            </option>

                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                ပြီးစီးပြီး
                            </option>

                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                ပို့ဆောင်ပြီး
                            </option>

                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                ပယ်ချထားသည်
                            </option>

                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                ပယ်ဖျက်ထားသည်
                            </option>

                        </select>

                    </div>


                    {{-- Button --}}
                    <div class="col-lg-2">

                        <button type="submit" class="btn order-filter-btn w-100">

                            <i class="ti ti-filter me-1"></i>

                            စစ်ထုတ်မည်

                        </button>

                    </div>


                    {{-- Reset --}}
                    <div class="col-lg-2">

                        <a href="{{ url()->current() }}" class="btn order-reset-btn w-100">

                            <i class="ti ti-refresh me-1"></i>

                            ပြန်စမည်

                        </a>

                    </div>

                </div>

            </form>

        </div>



        {{-- =====================================================
            ORDER CARDS
        ====================================================== --}}

        <div class="row g-4">

            @forelse ($orderList as $index => $order)
                @php

                    $status = strtolower($order->status ?? 'pending');

                    $statusData = [
                        'pending' => [
                            'text' => 'စောင့်ဆိုင်းနေသည်',
                            'class' => 'order-status-pending',
                            'icon' => 'ti-clock',
                        ],

                        'approved' => [
                            'text' => 'အတည်ပြုထားသည်',
                            'class' => 'order-status-approved',
                            'icon' => 'ti-circle-check',
                        ],

                        'accepted' => [
                            'text' => 'လက်ခံထားသည်',
                            'class' => 'order-status-accepted',
                            'icon' => 'ti-thumb-up',
                        ],

                        'completed' => [
                            'text' => 'ပြီးစီးပြီး',
                            'class' => 'order-status-completed',
                            'icon' => 'ti-check',
                        ],

                        'delivered' => [
                            'text' => 'ပို့ဆောင်ပြီး',
                            'class' => 'order-status-completed',
                            'icon' => 'ti-package',
                        ],

                        'rejected' => [
                            'text' => 'ပယ်ချထားသည်',
                            'class' => 'order-status-rejected',
                            'icon' => 'ti-x',
                        ],

                        'cancelled' => [
                            'text' => 'ပယ်ဖျက်ထားသည်',
                            'class' => 'order-status-cancelled',
                            'icon' => 'ti-ban',
                        ],
                    ];

                    $currentStatus = $statusData[$status] ?? $statusData['pending'];

                @endphp


                <div class="col-12 col-md-6 col-xl-4" style="--order-delay: {{ $index * 0.07 }}s">

                    <div class="order-card">


                        {{-- =================================================
                            CARD HEADER
                        ================================================== --}}

                        <div class="order-card-header">

                            <div>

                                <span class="order-number-label">
                                    ORDER REQUEST
                                </span>

                                <h5>
                                    #ORD-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                </h5>

                            </div>


                            <div class="order-status
                                {{ $currentStatus['class'] }}">

                                <i class="ti {{ $currentStatus['icon'] }}"></i>

                                {{ $currentStatus['text'] }}

                            </div>

                        </div>


                        {{-- =================================================
                            BUYER
                        ================================================== --}}

                        <div class="order-buyer">

                            <div class="buyer-mini-avatar">

                                <i class="ti ti-building-store"></i>

                            </div>

                            <div>

                                <small>
                                    ဝယ်ယူသူ
                                </small>

                                <strong>
                                    {{ $order->business_name ?? 'Buyer' }}
                                </strong>

                                <span>
                                    {{ $order->phone ?? 'ဖုန်းမရှိပါ' }}
                                </span>

                            </div>

                        </div>


                        {{-- =================================================
                            CROP
                        ================================================== --}}

                        <div class="crop-highlight">

                            <div class="crop-icon">

                                <i class="ti ti-plant-2"></i>

                            </div>

                            <div>

                                <small>
                                    လိုအပ်သောသီးနှံ
                                </small>

                                <h5>
                                    {{ $order->crop_name ?? '-' }}
                                </h5>

                            </div>

                        </div>


                        {{-- =================================================
                            QUANTITY
                        ================================================== --}}

                        <div class="quantity-section">

                            <div class="quantity-top">

                                <span>
                                    လိုအပ်သောပမာဏ
                                </span>

                                <strong>
                                    {{ number_format($order->quantity_required ?? 0, 2) }}
                                    {{ $order->unit ?? '' }}
                                </strong>

                            </div>


                            <div class="quantity-bar">

                                <div class="quantity-progress" style="width: 72%">
                                </div>

                            </div>


                            <div class="quantity-caption">
                                ဝယ်ယူရန်လိုအပ်သော ပမာဏ
                            </div>

                        </div>


                        {{-- =================================================
                            PRICE + QUALITY
                        ================================================== --}}

                        <div class="requirement-grid">

                            {{-- Price --}}
                            <div class="requirement-box">

                                <div class="requirement-icon price">

                                    <i class="ti ti-currency-dollar"></i>

                                </div>

                                <div>

                                    <small>
                                        မျှော်မှန်းဈေးနှုန်း
                                    </small>

                                    <strong>

                                        @if ($order->expected_price_range !== null)
                                            {{ number_format($order->expected_price_range, 2) }}
                                        @else
                                            မသတ်မှတ်ရသေး
                                        @endif

                                    </strong>

                                </div>

                            </div>


                            {{-- Quality --}}
                            <div class="requirement-box">

                                <div class="requirement-icon quality">

                                    <i class="ti ti-star"></i>

                                </div>

                                <div>

                                    <small>
                                        အရည်အသွေး
                                    </small>

                                    <strong>
                                        {{ $order->quality_requirement ?? 'မသတ်မှတ်ရသေး' }}
                                    </strong>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                            LOCATION
                        ================================================== --}}

                        <div class="delivery-location">

                            <div class="location-pin">

                                <i class="ti ti-map-pin"></i>

                            </div>

                            <div>

                                <small>
                                    ပို့ဆောင်ရမည့်နေရာ
                                </small>

                                <p>

                                    {{ $order->township ?? '-' }},
                                    {{ $order->state_region ?? '-' }}

                                </p>

                                <span>

                                    {{ $order->address ?? '-' }}

                                </span>

                            </div>

                        </div>


                        {{-- =================================================
                            NEEDED DATE
                        ================================================== --}}

                        <div class="needed-date">

                            <div class="date-icon">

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
                                        မသတ်မှတ်ရသေး
                                    @endif

                                </strong>

                            </div>

                            <i class="ti ti-arrow-right date-arrow"></i>

                        </div>


                        {{-- =================================================
                            ACTIONS
                        ================================================== --}}

                        <div class="order-actions">

                            <a href="{{ route('buyer#orderDetail', $order->id) }}" class="order-detail-btn">

                                <i class="ti ti-eye"></i>

                                အသေးစိတ်ကြည့်ရန်

                            </a>


                            <a href="{{ route('buyer#orderEdit', $order->id) }}" class="order-edit-btn">

                                <i class="ti ti-edit"></i>

                            </a>

                        </div>

                    </div>

                </div>


            @empty


                {{-- =================================================
                    EMPTY
                ================================================== --}}

                <div class="col-12">

                    <div class="order-empty">

                        <div class="empty-order-icon">

                            <i class="ti ti-file-off"></i>

                        </div>

                        <h5>
                            ဝယ်ယူရန်တောင်းဆိုချက် မရှိသေးပါ
                        </h5>

                        <p>
                            လက်ရှိတွင် ပြသရန် Buyer Order မရှိသေးပါ။
                        </p>

                    </div>

                </div>
            @endforelse

        </div>

    </div>
@endsection
