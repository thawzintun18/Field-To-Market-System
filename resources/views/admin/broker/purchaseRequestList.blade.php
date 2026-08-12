@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ဝယ်ယူတောင်းဆိုမှုစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">ဝယ်ယူတောင်းဆိုမှုစာရင်း</li>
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
                <a href="{{ route('broker#purchaseRequestList', [$user_id, $broker_id]) }}"
                    class="broker-nav-item {{ request()->routeIs('broker#purchaseRequestList') ? 'active' : '' }}">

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
                <a href="{{ route('broker#purchaseList', [$user_id, $broker_id]) }}" class="broker-nav-item">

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
                <a href="{{ route('broker#warehouseList' , [$user_id, $broker_id]) }}" class="broker-nav-item">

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
                <a href="{{ route('broker#buyerOrderList' , [$user_id, $broker_id]) }}" class="broker-nav-item">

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


        <div class="purchase-request-section"> {{-- ========================================= PAGE HEADER ========================================== --}} <div class="purchase-request-header">
                <h4> <i class="ti ti-file-invoice me-2 text-primary"></i> ဝယ်ယူရန်တောင်းဆိုချက်စာရင်း </h4>
                <p> တောင်သူများထံသို့ တင်ထားသော ဝယ်ယူရန်တောင်းဆိုချက်များကို ကြည့်ရှုနိုင်ပါသည်။ </p>
            </div> {{-- ========================================= REQUEST LIST ========================================== --}} <div class="row g-4">
                @forelse ($purchaseRequests as $item)
                    {{-- 1 Row = 2 Columns --}} <div class="col-12 col-lg-6 request-col">
                        <div class="request-card"> {{-- ================================= CARD TOP ================================== --}} <div class="request-card-top">
                                {{-- Status --}} @php
                                    $statusMap = [
                                        'pending' => [
                                            'label' => 'စောင့်ဆိုင်းနေသည်',
                                            'class' => 'status-pending',
                                            'icon' => 'ti-clock',
                                        ],
                                        'accepted' => [
                                            'label' => 'လက်ခံထားသည်',
                                            'class' => 'status-accepted',
                                            'icon' => 'ti-circle-check',
                                        ],
                                        'rejected' => [
                                            'label' => 'ပယ်ချထားသည်',
                                            'class' => 'status-rejected',
                                            'icon' => 'ti-circle-x',
                                        ],
                                        'cancelled' => [
                                            'label' => 'ပယ်ဖျက်ထားသည်',
                                            'class' => 'status-cancelled',
                                            'icon' => 'ti-ban',
                                        ],
                                    ];
                                    $currentStatus = $statusMap[$item->status] ?? [
                                        'label' => $item->status,
                                        'class' => 'status-cancelled',
                                        'icon' => 'ti-info-circle',
                                    ];
                                @endphp <div class="request-status"> <span
                                        class="{{ $currentStatus['class'] }}"> <i
                                            class="ti {{ $currentStatus['icon'] }}"></i> {{ $currentStatus['label'] }}
                                    </span> </div> {{-- Icon --}} <div class="request-icon"> <i
                                        class="ti ti-file-invoice"></i> </div> {{-- Title --}} <h5
                                    class="request-title"> {{ $item->crop_name ?? 'သီးနှံ' }}သီးနှံ </h5>
                                <div class="request-subtitle"> <i class="ti ti-hash me-1"></i> Request ID :
                                    {{ $item->id }} </div>
                            </div> {{-- ================================= CARD BODY ================================== --}} <div class="request-card-body"> {{-- Farmer --}} <div
                                    class="request-info">
                                    <div class="request-info-icon"> <i class="ti ti-user"></i> </div>
                                    <div>
                                        <div class="request-info-label"> တောင်သူအမည် </div>
                                        <div class="request-info-value"> {{ $item->farmer_name ?? '-' }} </div>
                                    </div>
                                </div> {{-- Broker / Station --}} <div class="request-info">
                                    <div class="request-info-icon"> <i class="ti ti-building-store"></i> </div>
                                    <div>
                                        <div class="request-info-label"> ဝယ်ယူရေးဒိုင် </div>
                                        <div class="request-info-value"> {{ $item->station_name ?? '-' }} </div>
                                    </div>
                                </div> {{-- Crop --}} <div class="request-info">
                                    <div class="request-info-icon"> <i class="ti ti-plant-2"></i> </div>
                                    <div>
                                        <div class="request-info-label"> သီးနှံ </div>
                                        <div class="request-info-value"> {{ $item->crop_name ?? '-' }} </div>
                                    </div>
                                </div> {{-- Quantity --}} <div class="request-info">
                                    <div class="request-info-icon"> <i class="ti ti-scale"></i> </div>
                                    <div>
                                        <div class="request-info-label"> ဝယ်ယူလိုသည့်ပမာဏ </div>
                                        <div class="request-info-value request-quantity">
                                            {{ $item->requested_quantity ?? '-' }}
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
                                        </div>
                                    </div>
                                </div> {{-- Offered Price --}} <div class="request-info">
                                    <div class="request-info-icon"> <i class="ti ti-currency-dollar"></i> </div>
                                    <div>
                                        <div class="request-info-label"> ကမ်းလှမ်းဈေးနှုန်း(တစ်ယူနစ်) </div>
                                        <div class="request-info-value request-price"> {{ $item->offered_price ?? '-' }}
                                            ကျပ် </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                </div> @empty {{-- ================================= EMPTY ================================== --}} <div class="col-12">
                        <div class="request-empty"> <i class="ti ti-file-off"></i>
                            <h5> ဝယ်ယူရန်တောင်းဆိုချက် မရှိသေးပါ </h5>
                            <p> Broker မှ Farmer များထံသို့ တင်ထားသော Purchase Request မရှိသေးပါ။ </p>
                        </div>
                    </div>
                @endforelse
            </div> {{-- ========================================= PAGINATION ========================================== --}}
            {{-- @if ($purchaseRequests->hasPages())
                <div class="mt-4"> {{ $purchaseRequests->links() }} </div>
            @endif --}}
        </div>
    </div>
@endsection
