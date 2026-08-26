@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ဝယ်ယူပြီးသောသီးနှံစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">ဝယ်ယူပြီးသောသီးနှံစာရင်း</li>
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
                <a href="{{ route('broker#purchaseList', [$user_id, $broker_id]) }}"
                    class="broker-nav-item {{ request()->routeIs('broker#purchaseList') ? 'active' : '' }}">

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
                <a href="{{ route('broker#warehouseList', [$user_id, $broker_id]) }}" class="broker-nav-item">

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
                <a href="{{ route('broker#buyerOrderList', [$user_id, $broker_id]) }}" class="broker-nav-item">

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


        <div class="purchase-list-section">

            <div class="purchase-list-heading">

                <div>
                    <h4>
                        <i class="ti ti-shopping-cart-check me-2"></i>
                        ဝယ်ယူပြီးသောသီးနှံစာရင်း
                    </h4>

                    <p>
                        တောင်သူများထံမှ ဝယ်ယူပြီးစီးထားသော
                        သီးနှံများ၏ အချက်အလက်များ
                    </p>
                </div>

                <div class="purchase-total-badge">

                    <i class="ti ti-package"></i>

                    <span>
                        စုစုပေါင်း {{ $purchaseList->count() }} ခု
                    </span>

                </div>

            </div>


            {{-- =========================================
         PURCHASE LIST
    ========================================== --}}

            <div class="row g-4">

                @forelse ($purchaseList as $item)
                    {{-- 1 Row = 2 Columns --}}

                    <div class="col-12 col-lg-6 purchase-item-col">

                        <div class="purchase-card">


                            {{-- =================================
                         CARD HEADER
                    ================================== --}}

                            <div class="purchase-card-header">

                                <div class="purchase-crop-icon">

                                    <i class="ti ti-leaf"></i>

                                </div>

                                <div class="purchase-crop-title">

                                    <span>
                                        ဝယ်ယူထားသောသီးနှံ
                                    </span>

                                    <h5 class=" py-2">
                                        {{ $item->crop_name ?? '-' }}
                                    </h5>

                                </div>


                                {{-- Purchase ID --}}

                                <div class="purchase-id">

                                    <small>
                                        ဝယ်ယူမှုအမှတ်
                                    </small>

                                    <strong>
                                        #{{ $item->purchase_id }}
                                    </strong>

                                </div>

                            </div>


                            {{-- =================================
                         PURCHASE DATE
                    ================================== --}}

                            <div class="purchase-date">

                                <i class="ti ti-calendar-event"></i>

                                <span>
                                    ဝယ်ယူသည့်နေ့
                                </span>

                                <strong>
                                    {{ $item->purchased_at ?? '-' }}
                                </strong>

                            </div>


                            {{-- =================================
                         FARMER / STATION
                    ================================== --}}

                            <div class="purchase-info-grid">


                                {{-- Farmer --}}

                                <div class="purchase-info-box farmer-box">

                                    <div class="purchase-info-icon">

                                        <i class="ti ti-user"></i>

                                    </div>

                                    <div>

                                        <small>
                                            တောင်သူ
                                        </small>

                                        <strong>
                                            {{ $item->farmer_name ?? '-' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Station --}}

                                <div class="purchase-info-box station-box">

                                    <div class="purchase-info-icon">

                                        <i class="ti ti-building-store"></i>

                                    </div>

                                    <div>

                                        <small>
                                            ဝယ်ယူရေးဒိုင်
                                        </small>

                                        <strong>
                                            {{ $item->station_name ?? '-' }}
                                        </strong>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================
                         WEIGHT SUMMARY
                    ================================== --}}

                            <div class="weight-section">

                                <div class="weight-section-title">

                                    <i class="ti ti-scale"></i>

                                    <span>
                                        အလေးချိန်အချက်အလက်
                                    </span>

                                </div>


                                <div class="weight-grid">


                                    {{-- Gross Weight --}}

                                    <div class="weight-box gross">

                                        <small>
                                            စုစုပေါင်းအလေးချိန်
                                        </small>

                                        <strong>
                                            {{ $item->total_gross_weight ?? '-' }}
                                        </strong>

                                        <span>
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
                                        </span>

                                    </div>


                                    {{-- Deduction --}}

                                    <div class="weight-box deduction">

                                        <small>
                                            လျှော့ချအလေးချိန်
                                        </small>

                                        <strong>
                                            {{ $item->total_deduction ?? '-' }}
                                        </strong>

                                        <span>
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
                                        </span>

                                    </div>


                                    {{-- Net Weight --}}

                                    <div class="weight-box net">

                                        <small>
                                            အသားတင်အလေးချိန်
                                        </small>

                                        <strong>
                                            {{ $item->net_weight ?? '-' }}
                                        </strong>

                                        <span>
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
                                        </span>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================
                         PRICE / GRADE
                    ================================== --}}

                            <div class="purchase-bottom-info">


                                {{-- Grade --}}

                                <div class="grade-info">

                                    <div class="grade-icon">

                                        <i class="ti ti-award"></i>

                                    </div>

                                    <div>

                                        <small>
                                            အရည်အသွေးအဆင့်
                                        </small>

                                        <strong>
                                            Grade{{ $item->grade_name ?? 'သတ်မှတ်ထားခြင်းမရှိ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Price --}}

                                <div class="price-info">

                                    <small>
                                        တစ်ယူနစ်ဈေးနှုန်း
                                    </small>

                                    <strong>
                                        {{ $item->price_per_unit ?? '-' }}
                                        ကျပ်
                                    </strong>

                                </div>

                            </div>


                            {{-- =================================
                         TOTAL AMOUNT
                    ================================== --}}

                            <div class="total-purchase-box">

                                <div>

                                    <small>
                                        စုစုပေါင်းဝယ်ယူငွေ
                                    </small>

                                    <strong>
                                        {{ $item->total_amount ?? '-' }}
                                        ကျပ်
                                    </strong>

                                </div>

                                <div class="total-money-icon">

                                    <i class="ti ti-cash"></i>

                                </div>

                            </div>


                            {{-- =================================
                         PAYMENT BUTTON
                    ================================== --}}

                            <div class="purchase-action">

                                <a href="{{ route('broker#farmerPaymentList', [$user_id, $broker_id, $item->purchase_id]) }}"
                                    class="payment-btn">

                                    <span class="payment-btn-icon">

                                        <i class="ti ti-wallet"></i>

                                    </span>

                                    <span>
                                        တောင်သူသို့ ငွေပေးချေထားမှုကြည့်ရန်
                                    </span>

                                    <i class="ti ti-arrow-right payment-arrow"></i>

                                </a>

                            </div>


                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="purchase-empty">

                            <div class="empty-icon">

                                <i class="ti ti-shopping-cart-off"></i>

                            </div>

                            <h5>
                                ဝယ်ယူပြီးသောသီးနှံ မရှိသေးပါ
                            </h5>

                            <p>
                                တောင်သူများထံမှ ဝယ်ယူပြီးစီးထားသော
                                သီးနှံစာရင်း မရှိသေးပါ။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>



    </div>
@endsection
