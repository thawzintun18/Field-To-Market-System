@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">သီးနှံစိုက်ပျိုးမှု အသေးစိတ်အချက်အလက်များ</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer-crop#list') }}">သီးနှံစိုက်ပျိုးမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer-crop#detail', $farmer_crop->id) }}">သီးနှံစိုက်ပျိုးမှု
                        အသေးစိတ်ကြည့်ရှုရန်</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer-crop#list') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-10 offset-md-1">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-5">
                                <img src="{{ asset('FarmerImages/' . $farmer_crop[0]->image) }}"
                                    class=" img-thumbnail w-100 my-3" height="200px" alt="">

                                <div class="card mt-3">
                                    <div class="card-body">
                                        <div class="row my-3">
                                            <div class="col-md-6">
                                                <h5 class=" text-md-start text-center">စိုက်ပျိုးထားသော သီးနှံ</h5>
                                            </div>
                                            <div class="col-md-6">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $farmer_crop[0]->name }} </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="row mt-3">
                                    <div class="col-md-4 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">လတ္တီကျု</h5>
                                                <p class=" text-center fs-5 fw-bold"> {{ $farmer_crop[0]->latitude }} ° N
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">လောင်ဂျီကျု</h5>
                                                <p class=" text-center fs-5 fw-bold"> {{ $farmer_crop[0]->longitude }} ° E
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">စိုက်ပျိုးမြေဧက</h5>
                                                <p class=" text-center fs-5 fw-bold mt-1">
                                                    {{ $farmer_crop[0]->farm_size_acre }} ဧက</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-6 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">စိုက်ပျိုးသည့်ရက်စွဲ</h5>
                                                <p class=" text-center fs-5 fw-bold"> {{ $farmer_crop[0]->planting_date }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">ခန့်မှန်းရိတ်သိမ်းမည့်ရက်စွဲ</h5>
                                                <p class=" text-center fs-5 fw-bold mt-1">
                                                    {{ $farmer_crop[0]->estimated_harvest_date }} </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <div class="row my-3">
                                            <div class="col-md-4">
                                                <h5 class=" text-md-start text-center">စုစုပေါင်းသီးနှံအထွက်ပမာဏ</h5>
                                            </div>
                                            <div class="col-md-8">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $farmer_crop[0]->total_quantity == null ? 'မရှိသေးပါ' : $farmer_crop[0]->total_quantity }}
                                                    @if ($farmer_crop[0]->unit == 'basket')
                                                        တင်း
                                                    @elseif ($farmer_crop[0]->unit == 'viss')
                                                        ပိဿာ
                                                    @elseif ($farmer_crop[0]->unit == 'kg')
                                                        ကီလိုဂရမ်
                                                    @elseif ($farmer_crop[0]->unit == 'ton')
                                                        တန်
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row my-3">
                                            <div class="col-md-4">
                                                <h5 class=" text-md-start text-center">တိုင်းဒေသကြီး</h5>
                                            </div>
                                            <div class="col-md-8">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $farmer_crop[0]->region }} </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row my-3">
                                            <div class="col-md-4">
                                                <h5 class=" text-md-start text-center">စိုက်ပျိုးမြေ၏နေရာ</h5>
                                            </div>
                                            <div class="col-md-8">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $farmer_crop[0]->address }} </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card  mt-3">
                    <div class="row">
                        <div class="d-flex justify-content-center my-3">
                            <h3>စိုက်ပျိုးမြေအတွက်ကုန်ကျစရိတ်မှတ်တမ်း</h3>
                        </div>

                        <div class="table-section col">
                            <div class="purchase-table-wrapper">
                                <table class="purchase-table">

                                    <thead>
                                        <tr>
                                            <th class="col-owner">အမျိုးအစား</th>
                                            <th class="col-station">အသေးစိတ်</th>
                                            <th class="col-farm">ကုန်ကျငွေ</th>
                                            <th class="col-crop">ကုန်ကျသည့်ရက်</th>
                                            <th class="col-weight">ဘောင်ချာပုံ</th>
                                            <th class="col-action">လုပ်ဆောင်ချက်</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @if ($cropExpense->count() > 0)
                                            @foreach ($cropExpense as $item)
                                                <tr>
                                                    <td>{!! $item->expense_type != null ? $item->expense_type : '<i class="fa-solid fa-x text-danger text-center"></i>' !!}</td>
                                                    <td>{!! $item->description != null ? $item->description : '<i class="fa-solid fa-x text-danger text-center"></i>' !!}</td>
                                                    <td>{!! $item->amount != null ? $item->amount : '<i class="fa-solid fa-x text-danger text-center"></i>' !!} ကျပ်</td>
                                                    <td><small>{!! $item->expense_date != null ? $item->expense_date : '<i class="fa-solid fa-x text-danger text-center"></i>' !!}</small></td>

                                                    <td>
                                                        <img class="receipt-thumbnail"
                                                            src="{{ asset($item->receipt_image != null ? '/CropExpenseReceiptImages/' . $item->receipt_image : '/default/receiptdefault.png') }}"
                                                            alt="ဘောင်ချာပုံ">
                                                    </td>

                                                    <td>
                                                        @if ($item->id)
                                                            <a href="{{ route('farmer#editCropExpense', $item->id) }}"
                                                                class="btn btn-outline-secondary">
                                                                <i class="fa-solid fa-pen-to-square"></i>
                                                            </a>

                                                            <button class="btn btn-outline-danger"
                                                                onclick="DeleteData({{ $item->id }})">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="9" class="empty-data">
                                                    ကုန်ကျစရိတ် မရှိသေးပါ။
                                                </td>
                                            </tr>
                                        @endif

                                    </tbody>

                                </table>
                            </div>
                        </div>

                        <div class="d-md-flex justify-content-md-between mt-2">
                            <div class="">
                                <p class=" text-primary">စုစုပေါင်းကုန်ကျစရိတ် - {{ $totalExpense }} ကျပ်</p>
                            </div>
                            <div class="">
                                <span>{{ $cropExpense->links() }}</span>
                            </div>
                        </div>

                        <div id="receiptImageModal" class="receipt-image-modal">

                            <span class="receipt-modal-close">&times;</span>

                            <img id="receiptImagePreview" class="receipt-image-preview" src=""
                                alt="ဘောင်ချာပုံ">

                        </div>

                    </div>
                </div>
            </div>
        </div> --}}

        <div class="crop-detail-page">

            <div class="crop-detail-wrapper">

                @if ($farmer_crop)


                    {{-- =====================================================
                 HERO
            ====================================================== --}}

                    <div class="crop-hero-card">

                        <div class="row align-items-center">

                            {{-- IMAGE --}}
                            <div class="col-md-4">

                                <div class="crop-hero-image">

                                    @if ($farmer_crop->image)
                                        <img src="{{ asset('FarmerImages/' . $farmer_crop->image) }}" alt="လယ်မြေပုံ">
                                    @else
                                        <div
                                            class="w-100 h-100 d-flex
                                    align-items-center
                                    justify-content-center
                                    bg-success">

                                            <i class="fa-solid fa-seedling" style="font-size:60px;color:white;">
                                            </i>

                                        </div>
                                    @endif

                                </div>

                            </div>


                            {{-- CONTENT --}}
                            <div class="col-md-8">

                                <div class="crop-hero-content">

                                    <small>

                                        <i class="fa-solid fa-leaf"></i>

                                        စိုက်ပျိုးသီးနှံ အသေးစိတ်

                                    </small>


                                    <h2>

                                        {{ $farmer_crop->name }}

                                    </h2>


                                    <p>

                                        လယ်မြေ
                                        {{ $farmer_crop->farm_size_acre }}
                                        ဧကတွင် စိုက်ပျိုးထားသော သီးနှံ

                                    </p>


                                    {{-- STATUS --}}

                                    @php

                                        $status = strtoupper($farmer_crop->status);

                                        $statusData = [
                                            'PLANTED' => [
                                                'text' => 'စိုက်ပြီး',
                                                'icon' => 'fa-seedling',
                                                'class' => 'status-planted',
                                            ],

                                            'GROWING' => [
                                                'text' => 'ကြီးထွားနေဆဲ',
                                                'icon' => 'fa-chart-line',
                                                'class' => 'status-growing',
                                            ],

                                            'HARVESTED' => [
                                                'text' => 'ရိတ်သိမ်းပြီး',
                                                'icon' => 'fa-wheat-awn',
                                                'class' => 'status-harvested',
                                            ],

                                            'READY_TO_SELL' => [
                                                'text' => 'ဝယ်လို့ရပြီ',
                                                'icon' => 'fa-cart-shopping',
                                                'class' => 'status-ready',
                                            ],

                                            'SOLD' => [
                                                'text' => 'ရောင်းပြီး',
                                                'icon' => 'fa-circle-check',
                                                'class' => 'status-sold',
                                            ],

                                            'CANCELLED' => [
                                                'text' => 'ပျက်စီး',
                                                'icon' => 'fa-circle-xmark',
                                                'class' => 'status-cancelled',
                                            ],
                                        ];

                                        $currentStatus = $statusData[$status] ?? [
                                            'text' => $status,
                                            'icon' => 'fa-circle-info',
                                            'class' => '',
                                        ];

                                    @endphp


                                    <div class="crop-status {{ $currentStatus['class'] }}">

                                        <i class="fa-solid {{ $currentStatus['icon'] }}">
                                        </i>

                                        {{ $currentStatus['text'] }}

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                 BASIC INFORMATION
            ====================================================== --}}

                    <div class="crop-info-card">

                        <div class="crop-section-title">

                            <div class="crop-section-icon">

                                <i class="fa-solid fa-circle-info"></i>

                            </div>

                            <div>

                                <h5>
                                    စိုက်ပျိုးမှု အချက်အလက်
                                </h5>

                                <span>
                                    သီးနှံစိုက်ပျိုးမှု၏ အခြေခံအချက်အလက်များ
                                </span>

                            </div>

                        </div>


                        <div class="row g-3">

                            {{-- FARM SIZE --}}
                            <div class="col-md-4">

                                <div class="crop-info-item">

                                    <div class="crop-info-icon">

                                        <i class="fa-solid fa-vector-square"></i>

                                    </div>

                                    <div class="crop-info-label">
                                        လယ်မြေအကျယ်အဝန်း
                                    </div>

                                    <div class="crop-info-value">

                                        {{ $farmer_crop->farm_size_acre }}

                                        ဧက

                                    </div>

                                </div>

                            </div>


                            {{-- CROP --}}
                            <div class="col-md-4">

                                <div class="crop-info-item">

                                    <div class="crop-info-icon">

                                        <i class="fa-solid fa-wheat-awn"></i>

                                    </div>

                                    <div class="crop-info-label">
                                        စိုက်ပျိုးထားသော သီးနှံ
                                    </div>

                                    <div class="crop-info-value">

                                        {{ $farmer_crop->name }}

                                    </div>

                                </div>

                            </div>


                            {{-- PLANTING DATE --}}
                            <div class="col-md-4">

                                <div class="crop-info-item">

                                    <div class="crop-info-icon">

                                        <i class="fa-solid fa-calendar-plus"></i>

                                    </div>

                                    <div class="crop-info-label">
                                        စိုက်ပျိုးသည့်ရက်စွဲ
                                    </div>

                                    <div class="crop-info-value">

                                        {{ $farmer_crop->planting_date }}

                                    </div>

                                </div>

                            </div>


                            {{-- HARVEST DATE --}}
                            <div class="col-md-4">

                                <div class="crop-info-item">

                                    <div class="crop-info-icon">

                                        <i class="fa-solid fa-calendar-check"></i>

                                    </div>

                                    <div class="crop-info-label">
                                        ခန့်မှန်းရိတ်သိမ်းမည့်ရက်
                                    </div>

                                    <div class="crop-info-value">

                                        {{ $farmer_crop->estimated_harvest_date }}

                                    </div>

                                </div>

                            </div>


                            {{-- LATITUDE --}}
                            <div class="col-md-4">

                                <div class="crop-info-item">

                                    <div class="crop-info-icon">

                                        <i class="fa-solid fa-location-crosshairs"></i>

                                    </div>

                                    <div class="crop-info-label">
                                        မြောက်လတ္တီတွဒ်
                                    </div>

                                    <div class="crop-info-value">

                                        {{ $farmer_crop->latitude }}

                                    </div>

                                </div>

                            </div>


                            {{-- LONGITUDE --}}
                            <div class="col-md-4">

                                <div class="crop-info-item">

                                    <div class="crop-info-icon">

                                        <i class="fa-solid fa-location-dot"></i>

                                    </div>

                                    <div class="crop-info-label">
                                        လောင်ဂျီတွဒ်
                                    </div>

                                    <div class="crop-info-value">

                                        {{ $farmer_crop->longitude }}

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                     QUANTITY
                ================================================== --}}

                        @if ($farmer_crop->total_quantity)
                            <div class="quantity-box">

                                <div class="d-flex align-items-center gap-3">

                                    <div>

                                        <i class="fa-solid fa-weight-hanging"
                                            style="
                                    font-size:30px;
                                    color:#d97706;
                                    ">
                                        </i>

                                    </div>

                                    <div>

                                        <div
                                            style="
                                    font-size:12px;
                                    color:#92400e;
                                    ">

                                            စုစုပေါင်း ထွက်ရှိမည့်ပမာဏ

                                        </div>

                                        <div>

                                            <span class="quantity-number">

                                                {{ $farmer_crop->total_quantity }}

                                            </span>


                                            <span class="quantity-unit">

                                                @if ($farmer_crop->unit == 'basket')
                                                    တင်း
                                                @elseif ($farmer_crop->unit == 'viss')
                                                    ပိဿာ
                                                @elseif ($farmer_crop->unit == 'kg')
                                                    ကီလိုဂရမ်
                                                @elseif ($farmer_crop->unit == 'ton')
                                                    တန်
                                                @endif

                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>
                        @endif

                    </div>


                    {{-- =====================================================
                 STATUS TIMELINE
            ====================================================== --}}

                    <div class="crop-info-card">

                        <div class="crop-section-title">

                            <div class="crop-section-icon">

                                <i class="fa-solid fa-timeline"></i>

                            </div>

                            <div>

                                <h5>
                                    သီးနှံအခြေအနေ
                                </h5>

                                <span>
                                    လက်ရှိသီးနှံအခြေအနေကို ကြည့်ရှုနိုင်ပါသည်
                                </span>

                            </div>

                        </div>


                        @php

                            $statuses = [
                                'PLANTED' => [
                                    'text' => 'စိုက်ပြီး',
                                    'icon' => 'fa-seedling',
                                ],

                                'GROWING' => [
                                    'text' => 'ကြီးထွားနေဆဲ',
                                    'icon' => 'fa-chart-line',
                                ],

                                'HARVESTED' => [
                                    'text' => 'ရိတ်သိမ်းပြီး',
                                    'icon' => 'fa-wheat-awn',
                                ],

                                'READY_TO_SELL' => [
                                    'text' => 'ဝယ်လို့ရပြီ',
                                    'icon' => 'fa-cart-shopping',
                                ],

                                'SOLD' => [
                                    'text' => 'ရောင်းပြီး',
                                    'icon' => 'fa-circle-check',
                                ],
                            ];

                        @endphp


                        <div class="crop-timeline">

                            @foreach ($statuses as $key => $value)
                                <div
                                    class="timeline-item
                            {{ $status == $key ? 'active' : '' }}">

                                    <div class="timeline-icon">

                                        <i class="fa-solid {{ $value['icon'] }}">
                                        </i>

                                    </div>

                                    <div class="timeline-text">

                                        {{ $value['text'] }}

                                    </div>

                                </div>
                            @endforeach

                        </div>


                        @if ($status == 'CANCELLED')
                            <div class="alert alert-danger mt-4 mb-0">

                                <i class="fa-solid fa-circle-xmark me-2"></i>

                                ဤသီးနှံစိုက်ပျိုးမှုသည်
                                <strong>ပျက်စီး</strong>
                                အခြေအနေသို့ ရောက်ရှိနေပါသည်။

                            </div>
                        @endif

                    </div>
                @else
                    {{-- =====================================================
                 NOT FOUND
            ====================================================== --}}

                    <div class="crop-info-card text-center py-5">

                        <i class="fa-solid fa-circle-exclamation"
                            style="
                    font-size:55px;
                    color:#ef4444;
                    ">
                        </i>

                        <h5 class="mt-3">
                            စိုက်ပျိုးသီးနှံအချက်အလက် မတွေ့ရှိပါ
                        </h5>

                        <p class="text-muted">
                            တောင်းဆိုထားသော စိုက်ပျိုးသီးနှံအချက်အလက်ကို
                            ရှာမတွေ့ပါ။
                        </p>

                    </div>

                @endif

            </div>

        </div>

        {{-- crop expense --}}

        <div class="expense-page">

            <div class="container">

                {{-- =====================================================
             TOTAL EXPENSE
        ====================================================== --}}

                <div class="total-expense-box">

                    <div class="d-flex align-items-center">

                        <div class="total-icon me-3">
                            <i class="fa-solid fa-coins"></i>
                        </div>

                        <div>

                            <div class="total-title">
                                သီးနှံစိုက်ခင်း စုစုပေါင်းကုန်ကျစရိတ်
                            </div>

                            <div class="total-value">

                                {{ $totalExpense }}

                                <span class="total-unit">
                                    ကျပ်
                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- =====================================================
             EXPENSE LIST
        ====================================================== --}}

                @if ($cropExpense->count() > 0)
                    <div class="row g-4">

                        @foreach ($cropExpense as $index => $item)
                            {{-- 1 ROW = 3 COLUMNS --}}
                            <div class="col-xl-4 col-lg-4 col-md-6 col-sm-12">

                                <div class="expense-card">

                                    {{-- CARD HEADER --}}
                                    <div class="expense-card-header">

                                        <div class="expense-icon">
                                            <i class="fa-solid fa-receipt"></i>
                                        </div>

                                        <span class="expense-number">
                                            အမှတ် {{ $index + 1 }}
                                        </span>

                                    </div>


                                    {{-- CARD BODY --}}
                                    <div class="expense-card-body">

                                        {{-- EXPENSE TYPE --}}
                                        <div class="expense-type">

                                            {{ $item->expense_type }}

                                        </div>


                                        {{-- DESCRIPTION --}}
                                        <div class="expense-description">

                                            @if ($item->description)
                                                {{ $item->description }}
                                            @else
                                                <span class="text-muted">
                                                    အသေးစိတ်မှတ်ချက် မရှိပါ
                                                </span>
                                            @endif

                                        </div>


                                        {{-- DATE --}}
                                        <div class="expense-info">

                                            <div class="expense-info-icon">
                                                <i class="fa-regular fa-calendar"></i>
                                            </div>

                                            <div>

                                                <div class="expense-info-label">
                                                    ကုန်ကျသည့်နေ့
                                                </div>

                                                <div class="expense-info-value">

                                                    {{ $item->expense_date }}

                                                </div>

                                            </div>

                                        </div>


                                        {{-- AMOUNT --}}
                                        <div class="expense-info">

                                            <div class="expense-info-icon">
                                                <i class="fa-solid fa-money-bill-wave"></i>
                                            </div>

                                            <div>

                                                <div class="expense-info-label">
                                                    ကုန်ကျငွေ
                                                </div>

                                                <div class="expense-info-value expense-amount">

                                                    {{ $item->amount }}

                                                    <small>ကျပ်</small>

                                                </div>

                                            </div>

                                        </div>


                                        {{-- RECEIPT --}}
                                        @if ($item->receipt_image)
                                            <div class="receipt-wrapper" title="ပြေစာပုံ ကြည့်ရန်">

                                                <img src="{{ asset('CropExpenseReceiptImages/' . $item->receipt_image) }}"
                                                    class="receipt-thumbnail" alt="ပြေစာပုံ">

                                                {{-- <div class="receipt-overlay">

                                                    <i class="fa-solid fa-magnifying-glass-plus"></i>

                                                </div> --}}

                                            </div>
                                        @else
                                            <div class="no-receipt">

                                                <i class="fa-regular fa-image"></i>

                                                <span>
                                                    ပြေစာပုံ မရှိပါ
                                                </span>

                                            </div>
                                        @endif

                                    </div>

                                </div>

                            </div>
                        @endforeach

                    </div>
                @else
                    {{-- EMPTY --}}
                    <div class="empty-expense">

                        <i class="fa-solid fa-receipt"></i>

                        <h5>
                            သီးနှံကုန်ကျစရိတ် မှတ်တမ်းမရှိသေးပါ
                        </h5>

                        <p>
                            ကုန်ကျစရိတ်ထည့်သွင်းပြီးပါက ဒီနေရာတွင် ပြသပေးပါမည်။
                        </p>

                    </div>
                @endif

            </div>

        </div>


        {{-- =========================================================
     RECEIPT IMAGE MODAL
========================================================= --}}

        <div id="receiptImageModal" class="receipt-modal">

            <div class="receipt-modal-content">

                <button type="button" class="receipt-modal-close" aria-label="ပိတ်ရန်">
                    <i class="fa-solid fa-xmark"></i>
                </button>

                <img id="receiptImagePreview" src="" alt="ပြေစာပုံ">

            </div>

        </div>

    </div>
@endsection
@section('DeleteData')
    <script>
        function DeleteData(id) {
            Swal.fire({
                title: "သေချာပါသလား?",
                text: "ဖျက်ပြီးပါက ပြန်လည်ရယူ၍ မရနိုင်ပါ။",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "ဖျက်မည်",
                cancelButtonText: "မဖျက်တော့ပါ"
            }).then((result) => {

                if (result.isConfirmed) {

                    Swal.fire({
                        title: "ဖျက်ပြီးပါပြီ!",
                        text: "ကုန်ကျစရိတ် အချက်အလက်ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/farmer/cropExpense/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection

@section('JS-content')
    {{-- <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =========================================
            // Get Elements
            // =========================================

            const receiptImages =
                document.querySelectorAll('.receipt-thumbnail');

            const modal =
                document.getElementById('receiptImageModal');

            const previewImage =
                document.getElementById('receiptImagePreview');

            const closeButton =
                document.querySelector('.receipt-modal-close');


            // =========================================
            // Open Image
            // =========================================

            receiptImages.forEach(function(image) {

                image.addEventListener('click', function() {

                    // Get clicked image source
                    previewImage.src = this.src;

                    // Show modal
                    modal.style.display = 'flex';

                    // Prevent background scrolling
                    document.body.style.overflow = 'hidden';

                });

            });


            // =========================================
            // Close Button
            // =========================================

            closeButton.addEventListener('click', function() {

                closeReceiptImage();

            });


            // =========================================
            // Click Outside Image
            // =========================================

            modal.addEventListener('click', function(event) {

                if (event.target === modal) {

                    closeReceiptImage();

                }

            });


            // =========================================
            // ESC Key
            // =========================================

            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    closeReceiptImage();

                }

            });


            // =========================================
            // Close Function
            // =========================================

            function closeReceiptImage() {

                modal.style.display = 'none';

                previewImage.src = '';

                // Enable scrolling again
                document.body.style.overflow = '';

            }

        });
    </script> --}}

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =========================================================
            // GET ELEMENTS
            // =========================================================

            const receiptImages =
                document.querySelectorAll('.receipt-thumbnail');

            const modal =
                document.getElementById('receiptImageModal');

            const previewImage =
                document.getElementById('receiptImagePreview');

            const closeButton =
                document.querySelector('.receipt-modal-close');


            // =========================================================
            // OPEN RECEIPT
            // =========================================================

            receiptImages.forEach(function(image) {

                image.addEventListener('click', function() {

                    previewImage.src = this.src;

                    modal.classList.add('show');

                    document.body.style.overflow = 'hidden';

                });

            });


            // =========================================================
            // CLOSE BUTTON
            // =========================================================

            closeButton.addEventListener('click', function() {

                closeReceiptImage();

            });


            // =========================================================
            // CLICK OUTSIDE
            // =========================================================

            modal.addEventListener('click', function(event) {

                if (event.target === modal) {

                    closeReceiptImage();

                }

            });


            // =========================================================
            // ESC KEY
            // =========================================================

            document.addEventListener('keydown', function(event) {

                if (
                    event.key === 'Escape' &&
                    modal.classList.contains('show')
                ) {

                    closeReceiptImage();

                }

            });


            // =========================================================
            // CLOSE FUNCTION
            // =========================================================

            function closeReceiptImage() {

                modal.classList.remove('show');

                previewImage.src = '';

                document.body.style.overflow = '';

            }

        });
    </script>
@endsection
