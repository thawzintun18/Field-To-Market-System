@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ဝယ်ယူမှုစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#farmList', $user_id) }}">စိုက်ခင်းမြေစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#purchaseRequestList', [$farmer_id, $user_id]) }}">ဝယ်ယူတောင်းဆိုမှုစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">ဝယ်ယူမှုစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="crop-nav-wrapper">

            <div class="row g-4">
                @forelse ($purchaseList as $item)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="purchase-record-card"> {{-- Decorative Background --}} <div
                                class="card-decoration decoration-one"></div>
                            <div class="card-decoration decoration-two"></div> {{-- ========================= Card Header ========================== --}} <div
                                class="purchase-header">
                                <div class="purchase-icon"> <i class="ti ti-shopping-cart"></i> </div>
                                <div class="purchase-title">
                                    <h5> {{ $item->crop_name }} ဝယ်ယူမှု </h5> <span> Purchase #{{ $item->purchase_id }}
                                    </span>
                                </div>
                                <div class="purchase-status"> <i class="ti ti-check"></i> ဝယ်ယူပြီး </div>
                            </div> {{-- ========================= Buying Station ========================== --}} <div class="station-info">
                                <div class="station-info-icon"> <i class="ti ti-building-store"></i> </div>
                                <div> <small> ဝယ်ယူရေးစင်တာ </small> <strong> {{ $item->station_name ?? 'မသိရှိပါ' }}
                                    </strong> </div>
                            </div> {{-- ========================= Farmer ========================== --}} <div class="farmer-info">
                                <div class="farmer-avatar"> <i class="ti ti-user"></i> </div>
                                <div class="farmer-detail"> <span> တောင်သူ </span> <strong> {{ $item->name }} </strong>
                                </div>
                                <div class="farm-size"> <span> လယ်ယာ </span> <strong> {{ $item->farm_size_acre }} ဧက
                                    </strong> </div>
                            </div> {{-- ========================= Weight Information ========================== --}} <div class="weight-section">
                                <div class="weight-box">
                                    <div class="weight-icon gross"> <i class="ti ti-scale"></i> </div>
                                    <div> <span> စုစုပေါင်းအလေးချိန် </span> <strong> {{ $item->total_gross_weight }}
                                            @if ($item->unit == 'basket')
                                                တင်း
                                            @elseif ($item->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($item->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($item->unit == 'ton')
                                                တန်
                                            @endif
                                        </strong> </div>
                                </div>
                                <div class="weight-box">
                                    <div class="weight-icon deduction"> <i class="ti ti-minus"></i> </div>
                                    <div> <span> လျော့ချအလေးချိန် </span> <strong> {{ $item->total_deduction }}
                                            @if ($item->unit == 'basket')
                                                တင်း
                                            @elseif ($item->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($item->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($item->unit == 'ton')
                                                တန်
                                            @endif
                                        </strong> </div>
                                </div>
                            </div> {{-- ========================= Amount ========================== --}} <div class="amount-section">
                                <div> <span> စုစုပေါင်းဝယ်ယူငွေ </span>
                                    <div class="amount"> {{ $item->total_amount }} <small> ကျပ် </small> </div>
                                </div>
                                <div class="amount-icon"> <i class="ti ti-wallet"></i> </div>
                            </div> {{-- ========================= Purchase Date ========================== --}} <div class="purchase-date"> <span> <i
                                        class="ti ti-calendar me-1"></i> ဝယ်ယူသည့်ရက် </span> <strong>
                                    {{ $item->purchased_at }} </strong> </div> {{-- ========================= Payment Button ========================== --}} <div
                                class="purchase-action"> <a
                                    href="{{ route('farmer#farmerPayment', [$farmer_id, $item->id, $user_id, $item->purchase_id]) }}"
                                    class="payment-btn"> <span class="payment-btn-icon"> <i class="ti ti-cash"></i> </span>
                                    <span> ငွေပေးချေမှုများ ကြည့်ရန် </span> <i class="ti ti-arrow-right payment-arrow"></i>
                                </a> </div>
                        </div>
                </div> @empty {{-- ========================= Empty State ========================== --}} <div class="col-12">
                        <div class="purchase-empty-state">
                            <div class="empty-payment-icon"> <i class="ti ti-shopping-bag-off"></i> </div>
                            <h5> ဝယ်ယူမှုစာရင်း မရှိသေးပါ </h5>
                            <p> လက်ရှိဝယ်ယူရန်တောင်းဆိုချက်အတွက် ဝယ်ယူမှုမှတ်တမ်း မရှိသေးပါ။ </p>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endsection
