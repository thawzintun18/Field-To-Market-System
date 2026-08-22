@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">သိုလှောင်ရုံအတွင်းရှိ
                                သီးနှံ Batch စာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('broker#warehouseList', [$user_id, $broker_id]) }}">သိုလှောင်ရုံစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">သိုလှောင်ရုံအတွင်းရှိ
                                သီးနှံ Batch စာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>


        <div class="batch-list-section"> {{-- ============================ PAGE HEADER ============================= --}} <div class="batch-page-header">
                <h4> <i class="ti ti-packages me-2"></i> Warehouse Batch စာရင်း </h4>
                <p> Warehouse အတွင်းရှိ ဝယ်ယူပြီးသား သီးနှံ Batch များကို ကြည့်ရှုနိုင်ပါသည်။ </p>
            </div> {{-- ============================ BATCH CARDS 1 ROW = 3 COLUMNS ============================= --}} <div class="row g-4">
                @forelse ($batchList as $item)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="batch-card"> {{-- ============================ CARD HEADER ============================= --}} <div class="batch-card-header">
                                <div class="batch-icon"> <i class="ti ti-package"></i> </div>
                                <div class="batch-header-info">
                                    <div class="batch-code"> {{ $item->batch_code ?? 'Batch Code မရှိပါ' }} </div>
                                    <div class="batch-warehouse"> <i class="ti ti-building-warehouse me-1"></i>
                                        {{ $item->warehouse_name ?? 'Warehouse' }} </div>
                                </div> <span class="batch-code-badge"> BATCH </span>
                            </div> {{-- ============================ CROP ============================= --}} <div class="crop-display">
                                <div class="crop-label"> ဝယ်ယူထားသော သီးနှံ </div>
                                <div class="crop-name"> <i class="ti ti-leaf me-1"></i> {{ $item->crop_name ?? '-' }} </div>
                                <span class="crop-grade"> <i class="ti ti-award"></i> Grade: {{ $item->grade_name ?? '-' }}
                                </span>
                            </div> {{-- ============================ QUANTITY ============================= --}} <div class="batch-quantity-box">
                                <div class="quantity-icon"> <i class="ti ti-scale"></i> </div>
                                <div>
                                    <div class="quantity-label"> လက်ရှိ Batch ပမာဏ </div>
                                    <div class="quantity-value"> {{ $item->total_quantity ?? '0' }}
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
                            </div> {{-- ============================ QR CODE ============================= --}} <div class="batch-qr-section">
                                <div class="batch-qr-code"> {!! QrCode::size(70)->generate(route('batch#detail', $item->id)) !!} </div>
                                <div class="qr-info">
                                    <div class="qr-title"> <i class="ti ti-qrcode me-1"></i> Batch QR Code </div>
                                    <p class="qr-description"> QR Code ကို Scan ပြုလုပ်ပြီး Batch ၏ အသေးစိတ်အချက်အလက်များကို
                                        ကြည့်ရှုနိုင်ပါသည်။ </p>
                                </div>
                            </div> {{-- ============================ DETAIL BUTTON ============================= --}} <div class="batch-action"> <a href="{{ route('broker#batchPurchaseList' , [$user_id, $broker_id , $warehouse_id , $item->id]) }}"
                                    class="batch-detail-btn"> <i class="ti ti-shopping-cart"></i> <span>Batch ထဲရှိ ဝယ်ထားပြီးသား
                                        သီးနှံများ ကြည့်ရန် </span> <i class="ti ti-arrow-right ms-auto"></i> </a> </div>
                        </div>
                </div> @empty {{-- ============================ EMPTY STATE ============================= --}} <div class="col-12">
                        <div class="batch-empty">
                            <div class="batch-empty-icon"> <i class="ti ti-package-off"></i> </div>
                            <h5> Batch မရှိသေးပါ </h5>
                            <p> လက်ရှိ Warehouse အတွင်းတွင် ဝယ်ယူပြီးသား သီးနှံ Batch မရှိသေးပါ။ </p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>


    </div>
@endsection
