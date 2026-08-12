@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">သိုလှောင်ရုံစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">သိုလှောင်ရုံစာရင်း</li>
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
                <a href="{{ route('broker#warehouseList', [$user_id, $broker_id]) }}"
                    class="broker-nav-item {{ request()->routeIs('broker#warehouseList') ? 'active' : '' }}">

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


        <div class="warehouse-list-section">

            {{-- =====================================================
         HEADER
    ====================================================== --}}

            <div class="warehouse-list-header">

                <div class="warehouse-header-left">

                    <div class="warehouse-header-icon">

                        <i class="ti ti-building-warehouse"></i>

                    </div>

                    <div>

                        <h4>
                            သိုလှောင်ရုံစာရင်း
                        </h4>

                        <p>
                            အဝယ်ဒိုင်၏ သိုလှောင်ရုံများနှင့်
                            သိုလှောင်နိုင်မှုပမာဏများ
                        </p>

                    </div>

                </div>


                <div class="warehouse-count">

                    <i class="ti ti-building-warehouse"></i>

                    <span>
                        {{ $warehouseList->count() }} ခု
                    </span>

                </div>

            </div>


            {{-- =====================================================
         WAREHOUSE LIST
    ====================================================== --}}

            <div class="row g-4">

                @forelse ($warehouseList as $item)
                    {{-- 1 Row = 3 Columns --}}

                    <div class="col-12 col-md-6 col-xl-4 warehouse-col">

                        <div class="warehouse-card">


                            {{-- =================================================
                         CARD TOP
                    ================================================== --}}

                            <div class="warehouse-card-top">

                                <div class="warehouse-image-icon">

                                    <i class="ti ti-building-warehouse"></i>

                                </div>


                                <div class="warehouse-title">

                                    <span>
                                        သိုလှောင်ရုံ
                                    </span>

                                    <h5 class=" py-2">
                                        {{ $item->name ?? '-' }}
                                    </h5>

                                </div>


                                <div class="warehouse-status">

                                    <span>

                                        <i class="ti ti-circle-check"></i>

                                        အသုံးပြုနေသည်

                                    </span>

                                </div>

                            </div>


                            {{-- =================================================
                         STATION
                    ================================================== --}}

                            <div class="warehouse-station">

                                <div class="station-icon">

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


                            {{-- =================================================
                         LOCATION
                    ================================================== --}}

                            <div class="warehouse-location">

                                <div class="location-icon">

                                    <i class="ti ti-map-pin"></i>

                                </div>

                                <div>

                                    <small>
                                        တည်နေရာ
                                    </small>

                                    <strong>
                                        {{ $item->city ?? '-' }}
                                    </strong>

                                    <span>
                                        {{ $item->location ?? '-' }}
                                    </span>

                                </div>

                            </div>


                            {{-- =================================================
                         CAPACITY
                    ================================================== --}}

                            <div class="warehouse-capacity">

                                <div class="capacity-header">

                                    <div>

                                        <small>
                                            သိုလှောင်နိုင်မှုပမာဏ
                                        </small>

                                        <strong>
                                            {{ $item->capacity ?? '-' }}
                                            <span>MT</span>
                                        </strong>

                                    </div>

                                    <div class="capacity-icon">

                                        <i class="ti ti-packages"></i>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                         BATCH BUTTON
                    ================================================== --}}

                            <div class="warehouse-action">

                                <a href="{{ route('broker#batchList' , [$user_id, $broker_id , $item->id]) }}"
                                    class="batch-btn">

                                    <span class="batch-btn-icon">

                                        <i class="ti ti-packages"></i>

                                    </span>

                                    <span>
                                        သိုလှောင်ရုံအတွင်းရှိ
                                        သီးနှံ Batch များကြည့်ရန်
                                    </span>

                                    <i class="ti ti-arrow-right batch-arrow"></i>

                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    {{-- =================================================
                 EMPTY
            ================================================== --}}

                    <div class="col-12">

                        <div class="warehouse-empty">

                            <div class="warehouse-empty-icon">

                                <i class="ti ti-building-warehouse"></i>

                            </div>

                            <h5>
                                သိုလှောင်ရုံ မရှိသေးပါ
                            </h5>

                            <p>
                                ဤအဝယ်ဒိုင်အတွက်
                                သိုလှောင်ရုံစာရင်း မရှိသေးပါ။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>



    </div>
@endsection
