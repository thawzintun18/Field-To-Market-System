@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">Batch ထဲရှိ ဝယ်ထားပြီးသား
                                သီးနှံ စာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('broker#warehouseList', [$user_id, $broker_id]) }}">သိုလှောင်ရုံစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('broker#batchList', [$user_id, $broker_id, $warehouse_id]) }}">သိုလှောင်ရုံအတွင်းရှိ
                                    သီးနှံ Batch စာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">Batch ထဲရှိ ဝယ်ထားပြီးသား
                                သီးနှံ စာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="batch-purchase-section"> {{-- ============================ PAGE HEADER ============================= --}} <div class="purchase-history-header">
                <h4> <i class="ti ti-shopping-cart-check me-2"></i> Batch အတွင်းရှိ ဝယ်ယူထားသော သီးနှံများ </h4>
                <p> လက်ရှိ Batch ထဲတွင် ပါဝင်သော ဝယ်ယူထားပြီးသား သီးနှံများ၏ အချက်အလက်များကို ကြည့်ရှုနိုင်ပါသည်။ </p>
            </div> {{-- ============================ PURCHASE CARDS 1 ROW = 3 COLUMNS ============================= --}} <div class="row g-4">
                @forelse ($batchPurchaseList as $item)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="purchase-history-card"> {{-- ============================ HEADER ============================= --}} <div class="purchase-card-header">
                                <div class="purchase-date-icon"> <i class="ti ti-calendar-check"></i> </div>
                                <div class="purchase-header-info">
                                    <div class="purchase-date-label"> ဝယ်ယူသည့်ရက် </div>
                                    <div class="purchase-date"> {{ $item->purchased_at ?? '-' }} </div>
                                </div> <span class="purchase-badge"> <i class="ti ti-check"></i> PURCHASED </span>
                            </div> {{-- ============================ CROP ============================= --}} <div class="purchase-crop-box">
                                <div class="purchase-crop-label"> ဝယ်ယူထားသော သီးနှံ </div>
                                <div class="purchase-crop-name"> <i class="ti ti-leaf me-1"></i>
                                    {{ $item->crop_name ?? '-' }} </div> <span class="purchase-grade"> <i
                                        class="ti ti-award"></i> Grade: {{ $item->grade_name ?? '-' }} </span>
                            </div> {{-- ============================ NET WEIGHT ============================= --}} <div class="net-weight-box">
                                <div class="weight-icon"> <i class="ti ti-scale"></i> </div>
                                <div>
                                    <div class="weight-label"> အသားတင်ပမာဏ </div>
                                    <div class="weight-value"> {{ $item->net_weight ?? '0' }}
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
                            </div> {{-- ============================ INFORMATION ============================= --}}
                            <div class="purchase-info-list">
                                {{-- Grade --}}
                                <div class="purchase-info-row">
                                    <div class="purchase-info-icon"> <i class="ti ti-award"></i> </div>
                                    <div>
                                        <div class="purchase-info-label"> အရည်အသွေးအဆင့် </div>
                                        <div class="purchase-info-value"> Grade{{ $item->grade_name ?? '-' }} </div>
                                    </div>
                                </div>
                            </div> {{-- ============================ BATCH CODE ============================= --}} <div class="purchase-batch-code">
                                <div>
                                    <div class="batch-code-label"> Batch Code </div>
                                </div>
                                <div class="batch-code-value"> <i class="ti ti-package me-1"></i>
                                    {{ $item->batch_code ?? '-' }} </div>
                            </div>
                        </div>
                </div> @empty {{-- ============================ EMPTY STATE ============================= --}} <div class="col-12">
                        <div class="purchase-empty">
                            <div class="purchase-empty-icon"> <i class="ti ti-shopping-cart-off"></i> </div>
                            <h5> ဝယ်ယူထားသော သီးနှံ မရှိသေးပါ </h5>
                            <p> လက်ရှိ Batch အတွင်းတွင် ဝယ်ယူထားပြီးသား သီးနှံအချက်အလက် မရှိသေးပါ။ </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>


    </div>
@endsection
