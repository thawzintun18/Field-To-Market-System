@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ဝယ်ယူသူအော်ဒါစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">ဝယ်ယူသူအော်ဒါစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>


        {{-- =========================================================
        BROKER NAVIGATION
        ========================================================= --}}

        <div class="broker-navigation">

            <div class="broker-nav-inner">

                {{-- Purchase Request --}}
                <a href="{{ route('broker#purchaseRequestList', [$user_id, $broker_id]) }}" class="broker-nav-item ">

                    <div class="broker-nav-icon request-icon-bg">
                        <i class="ti ti-file-invoice"></i>
                    </div>

                    <div class="broker-nav-text">

                        <span>
                            ဝယ်ယူတောင်းဆိုမှုစာရင်း
                        </span>

                        <small>
                            တောင်သူများထံ တင်ထားသောတောင်းဆိုမှု
                        </small>

                    </div>

                    <i class="ti ti-chevron-right broker-nav-arrow"></i>

                </a>


                {{-- Purchased Crop --}}
                <a href="{{ route('broker#purchaseList', [$user_id, $broker_id]) }}" class="broker-nav-item ">

                    <div class="broker-nav-icon purchase-icon-bg">
                        <i class="ti ti-shopping-cart"></i>
                    </div>

                    <div class="broker-nav-text">

                        <span>
                            ဝယ်ယူပြီးသောသီးနှံစာရင်း
                        </span>

                        <small>
                            တောင်သူများထံမှ ဝယ်ယူထားသောသီးနှံ
                        </small>

                    </div>

                    <i class="ti ti-chevron-right broker-nav-arrow"></i>

                </a>


                {{-- Warehouse --}}
                <a href="{{ route('broker#warehouseList', [$user_id, $broker_id]) }}" class="broker-nav-item ">

                    <div class="broker-nav-icon warehouse-icon-bg">
                        <i class="ti ti-building-warehouse"></i>
                    </div>

                    <div class="broker-nav-text">

                        <span>
                            သိုလှောင်ရုံစာရင်း
                        </span>

                        <small>
                            သီးနှံများသိုလှောင်ထားသောရုံများ
                        </small>

                    </div>

                    <i class="ti ti-chevron-right broker-nav-arrow"></i>

                </a>


                {{-- Buyer Order --}}
                <a href="{{ route('broker#buyerOrderList', [$user_id, $broker_id]) }}"
                    class="broker-nav-item {{ request()->routeIs('broker#buyerOrderList') ? 'active' : '' }}">

                    <div class="broker-nav-icon buyer-icon-bg">
                        <i class="ti ti-shopping-bag"></i>
                    </div>

                    <div class="broker-nav-text">

                        <span>
                            ဝယ်ယူသူအော်ဒါစာရင်း
                        </span>

                        <small>
                            ဝယ်ယူသူများထံမှ ရရှိသောအော်ဒါ
                        </small>

                    </div>

                    <i class="ti ti-chevron-right broker-nav-arrow"></i>

                </a>

            </div>

        </div>


        <div class="buyer-order-section">

            {{-- =====================================================
         HEADER
    ====================================================== --}}

            <div class="buyer-order-header">

                <div class="buyer-header-content">

                    <div class="buyer-header-icon">
                        <i class="ti ti-shopping-cart"></i>
                    </div>

                    <div>

                        <span class="buyer-header-label">
                            BUYER ORDERS
                        </span>

                        <h4>
                            ကုမ္ပဏီများ၏ အော်ဒါစာရင်း
                        </h4>

                        <p>
                            ကုမ္ပဏီများမှ အဝယ်ဒိုင်ထံသို့
                            တင်ထားသော ဝယ်ယူအော်ဒါများ
                        </p>

                    </div>

                </div>


                <div class="buyer-order-count">

                    <i class="ti ti-file-invoice"></i>

                    <span>
                        {{ $buyerOrders->count() }} အော်ဒါ
                    </span>

                </div>

            </div>


            {{-- =====================================================
         ORDER LIST
    ====================================================== --}}

            <div class="row g-4">

                @forelse ($buyerOrders as $item)
                    {{-- 1 ROW = 2 COLUMNS --}}

                    <div class="col-12 col-lg-6">

                        @php

                            $statusMap = [
                                'pending' => [
                                    'label' => 'အသစ်တင်ထား',
                                    'class' => 'order-status-pending',
                                    'icon' => 'ti-clock',
                                ],

                                'processing' => [
                                    'label' => 'ပွဲစား စလုပ်နေပြီ',
                                    'class' => 'order-status-processing',
                                    'icon' => 'ti-loader',
                                ],

                                'partial' => [
                                    'label' => 'တချို့ပဲရသေး',
                                    'class' => 'order-status-partial',
                                    'icon' => 'ti-adjustments-horizontal',
                                ],

                                'fulfilled' => [
                                    'label' => 'အပြည့်ရပြီး',
                                    'class' => 'order-status-fulfilled',
                                    'icon' => 'ti-circle-check',
                                ],

                                'cancelled' => [
                                    'label' => 'ဖျက်လိုက်',
                                    'class' => 'order-status-cancelled',
                                    'icon' => 'ti-circle-x',
                                ],
                            ];

                            $currentStatus = $statusMap[$item->status] ?? [
                                'label' => $item->status,
                                'class' => 'order-status-cancelled',
                                'icon' => 'ti-info-circle',
                            ];

                        @endphp


                        <div class="buyer-order-card">


                            {{-- =================================================
                         CARD HEADER
                    ================================================== --}}

                            <div class="buyer-order-card-header">

                                <div class="buyer-order-number">

                                    <div class="order-number-icon">
                                        <i class="ti ti-file-invoice"></i>
                                    </div>

                                    <div>

                                        <span>
                                            ဝယ်ယူအော်ဒါ
                                        </span>

                                        {{-- <strong>
                                            #{{ $item->buyer_order_id }}
                                        </strong> --}}

                                    </div>

                                </div>


                                {{-- STATUS --}}

                                <div class="buyer-order-status">

                                    <span class="{{ $currentStatus['class'] }}">

                                        <i class="ti {{ $currentStatus['icon'] }}"></i>

                                        {{ $currentStatus['label'] }}

                                    </span>

                                </div>

                            </div>


                            {{-- =================================================
                         BUYER
                    ================================================== --}}

                            <div class="buyer-profile">

                                <div class="buyer-avatar">

                                    <i class="ti ti-building-store"></i>

                                </div>

                                <div>

                                    <small>
                                        ကုမ္ပဏီ
                                    </small>

                                    <h5>
                                        {{ $item->business_name ?? '-' }}
                                    </h5>

                                </div>

                            </div>


                            {{-- =================================================
                         CROP
                    ================================================== --}}

                            <div class="order-crop-box">

                                <div class="crop-icon">

                                    <i class="ti ti-plant-2"></i>

                                </div>

                                <div>

                                    <small>
                                        ဝယ်ယူလိုသည့် သီးနှံ
                                    </small>

                                    <strong>
                                        {{ $item->crop_name ?? '-' }}
                                    </strong>

                                </div>

                            </div>


                            {{-- =================================================
                         ORDER DETAILS
                    ================================================== --}}

                            <div class="order-detail-grid">

                                {{-- Quantity --}}

                                <div class="order-detail-item">

                                    <div class="detail-icon quantity-icon">

                                        <i class="ti ti-scale"></i>

                                    </div>

                                    <div>

                                        <small>
                                            လိုအပ်သည့်ပမာဏ
                                        </small>

                                        <strong>

                                            {{ $item->quantity_required ?? '-' }}

                                            @if ($item->unit == 'basket')
                                                တင်း
                                            @elseif ($item->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($item->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($item->unit == 'ton')
                                                တန်
                                            @else
                                                {{ $item->unit }}
                                            @endif

                                        </strong>

                                    </div>

                                </div>


                                {{-- Price --}}

                                <div class="order-detail-item">

                                    <div class="detail-icon price-icon">

                                        <i class="ti ti-currency-dollar"></i>

                                    </div>

                                    <div>

                                        <small>
                                            မျှော်မှန်းဈေးနှုန်း
                                        </small>

                                        <strong class=" py-2">

                                            {{ $item->expected_price_range ?? '-' }}

                                            ကျပ်

                                        </strong>

                                    </div>

                                </div>


                                {{-- Quality --}}

                                <div class="order-detail-item">

                                    <div class="detail-icon quality-icon">

                                        <i class="ti ti-award"></i>

                                    </div>

                                    <div>

                                        <small>
                                            အရည်အသွေးလိုအပ်ချက်
                                        </small>

                                        <strong>

                                            Grade{{ $item->quality_requirement ?? '-' }}

                                        </strong>

                                    </div>

                                </div>


                                {{-- Needed Date --}}

                                <div class="order-detail-item">

                                    <div class="detail-icon date-icon">

                                        <i class="ti ti-calendar"></i>

                                    </div>

                                    <div>

                                        <small>
                                            လိုအပ်သည့်ရက်
                                        </small>

                                        <strong class=" py-2">

                                            {{ $item->needed_by_date ?? '-' }}

                                        </strong>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                         DELIVERY
                    ================================================== --}}

                            <div class="delivery-box">

                                <div class="delivery-icon">

                                    <i class="ti ti-map-pin"></i>

                                </div>

                                <div>

                                    <small>
                                        ပို့ဆောင်ရမည့်နေရာ
                                    </small>

                                    <strong>
                                        {{ $item->address ?? '-' }}
                                    </strong>

                                    <span>
                                        {{ $item->township ?? '-' }}
                                    </span>

                                    <span>
                                        {{ $item->state_region ?? '-' }}
                                    </span>

                                </div>

                            </div>


                            {{-- =================================================
                         BROKER
                    ================================================== --}}

                            <div class="broker-row">

                                <div>

                                    <i class="ti ti-building-store"></i>

                                    <span>
                                        အဝယ်ဒိုင်
                                    </span>

                                </div>

                                <strong>
                                    {{ $item->broker_name ?? '-' }}
                                </strong>

                            </div>


                            {{-- =================================================
                         INVOICE BUTTON
                    ================================================== --}}

                            <div class="buyer-order-action d-md-flex">

                                <a href="{{ route('broker#invoiceList' , [$user_id, $broker_id , $item->buyer_order_id]) }}" class="invoice-btn m-2">

                                    <span class="invoice-btn-icon">

                                        <i class="ti ti-file-invoice"></i>

                                    </span>

                                    <span>
                                        ငွေတောင်းခံလွှာစာရင်း ကြည့်ရန်
                                    </span>

                                    <i class="ti ti-arrow-right invoice-arrow"></i>

                                </a>

                                <a href="{{ route('broker#buyerOrderDetail', [
                                            'user_id' => $user_id,
                                            'broker_id' => $broker_id,
                                            'buyer_order_id' => $buyerOrders[0]->buyer_order_id
                                        ]) }}" class="invoice-btn m-2">

                                    <span class="invoice-btn-icon">

                                        <i class="ti ti-eye m-2"></i>

                                    </span>

                                    <span>
                                        အော်ဒါအသေးစိတ် ကြည့်ရန်
                                    </span>

                                    <i class="ti ti-arrow-right invoice-arrow"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    {{-- =================================================
                 EMPTY
            ================================================== --}}

                    <div class="col-12">

                        <div class="buyer-order-empty">

                            <div class="empty-icon">

                                <i class="ti ti-shopping-cart-off"></i>

                            </div>

                            <h5>
                                ဝယ်ယူအော်ဒါ မရှိသေးပါ
                            </h5>

                            <p>
                                ဝယ်ယူသူများမှ အဝယ်ဒိုင်ထံသို့
                                တင်ထားသော Buyer Order မရှိသေးပါ။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>



    </div>
@endsection
