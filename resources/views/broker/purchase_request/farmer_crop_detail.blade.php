@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                စိုက်ပျိုးသီးနှံ အသေးစိတ်အချက်အလက်
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb align-items-center mb-0 lh-1">
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('broker#brokerDashboard') }}">
                            <i class="ri-home-8-line fs-15 text-primary me-1">
                            </i>
                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <a href="{{ route('purchase_request#farmer_crop_list') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                စိုက်ပျိုးသီးနှံစာရင်း
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            အသေးစိတ်အချက်အလက်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 col-12">
                        <img src="{{ asset('FarmerImages/' . $farmer_crop[0]->image) }}" class="rounded-10" width="100%"
                            height="200px" />
                    </div>
                    <div class="col-md-6 col-12">

                        <div class="row my-3">
                            <div class="col-md-5 col-6">
                                <p class=" text-dark fs-4">စိုက်ပျိုးသူအမည်</p>
                            </div>
                            <div class="col-md-7 col-6">
                                <p class=" text-dark fs-4"> {{ $farmer_crop[0]->farmer_name }} </p>
                            </div>
                        </div>
                        <div class="row my-4">
                            <div class="col-md-5 col-6">
                                <p class=" text-dark fs-4">စိုက်ပျိုးမြေဧက</p>
                            </div>
                            <div class="col-md-7 col-6">
                                <p class=" text-dark fs-4"> {{ $farmer_crop[0]->farm_size_acre }} ဧက </p>
                            </div>
                        </div>
                        <div class="row my-4">
                            <div class="col-md-5 col-6">
                                <p class=" text-dark fs-4">စိုက်ပျိုးသီးနှံ</p>
                            </div>
                            <div class="col-md-7 col-6">
                                <p class=" text-dark fs-4">{{ $farmer_crop[0]->name }}</p>
                            </div>
                        </div>
                        <div class="row my-4">
                            <div class="col-md-5 col-6">
                                <p class=" text-dark fs-4">စုစုပေါင်းအထွက်နှုန်း</p>
                            </div>
                            <div class="col-md-7 col-6">
                                <p class=" text-dark fs-4">{{ $farmer_crop[0]->total_quantity }}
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
                        <div class="row my-4">
                            <div class="col-md-5 col-6">
                                <p class=" text-dark fs-4">လတ္တီကျု</p>
                            </div>
                            <div class="col-md-7 col-6">
                                <p class=" text-dark fs-4">{{ $farmer_crop[0]->latitude }} ° N</p>
                            </div>
                        </div>
                        <div class="row my-4">
                            <div class="col-md-5 col-6">
                                <p class=" text-dark fs-4">လောင်ဂျီကျု</p>
                            </div>
                            <div class="col-md-7 col-6">
                                <p class=" text-dark fs-4">{{ $farmer_crop[0]->longitude }} ° E</p>
                            </div>
                        </div>
                        <div class="row my-4">
                            <div class="col-md-5 col-6">
                                <p class=" text-dark fs-4">စိုက်ပျိုးသည့်ရက်စွဲ</p>
                            </div>
                            <div class="col-md-7 col-6">
                                <p class=" text-dark fs-4">{{ $farmer_crop[0]->planting_date }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row my-4">
                    <div class="col-md-6 d-flex justify-content-center">
                        <p class=" text-dark fs-4">တိုင်းဒေသကြီး</p>
                    </div>
                    <div class="col-md-6">
                        <p class=" text-dark fs-4 text-md-start text-center mt-md-0 mt-3"
                            style="text-align: justify; line-height: 30px;">{{ $farmer_crop[0]->region }}</p>
                    </div>
                </div>
                <div class="row my-4">
                    <div class="col-md-6 d-flex justify-content-center">
                        <p class=" text-dark fs-4">စိုက်ပျိုးမြေ၏နေရာ</p>
                    </div>
                    <div class="col-md-6">
                        <p class=" text-dark fs-4 text-md-start text-center mt-md-0 mt-3"
                            style="text-align: justify; line-height: 30px;">{{ $farmer_crop[0]->address }}</p>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="farmer-detail-page">

            <div class="container-fluid py-4">

                {{-- =========================================================
            PAGE HEADER
        ========================================================== --}}

                <div class="farmer-page-header mb-4">

                    <div>
                        <div class="header-small-title">
                            <i class="fa-solid fa-user-group"></i>
                            လယ်သမားအချက်အလက်
                        </div>

                        <h2>
                            လယ်သမား၏ ကိုယ်ရေးအချက်အလက်နှင့် စိုက်ခင်းအချက်အလက်
                        </h2>

                        <p>
                            လယ်သမား၏ ကိုယ်ရေးအချက်အလက်၊ စိုက်ခင်းအချက်အလက်နှင့်
                            တည်နေရာများကို အသေးစိတ်ကြည့်ရှုနိုင်ပါသည်။
                        </p>
                    </div>

                    <div class="farmer-header-badge">

                        <i class="fa-solid fa-seedling"></i>

                        စိုက်ပျိုးရေးအချက်အလက်

                    </div>

                </div>


                {{-- =========================================================
            FARMER PROFILE + FARM IMAGE
        ========================================================== --}}

                <div class="row g-4 mb-4">

                    {{-- =====================================================
                FARMER PROFILE
            ====================================================== --}}

                    <div class="col-xl-5 col-lg-6">

                        <div class="farmer-profile-card">

                            <div class="profile-card-top">

                                <div class="profile-image-wrapper">

                                    @if (!empty($farmer_crop[0]->userImage))
                                        <img src="{{ asset('FarmerProfileImg/' . $farmer_crop[0]->userImage) }}"
                                            alt="လယ်သမား Profile" class="farmer-profile-image">
                                    @else
                                        <div class="profile-image-placeholder">

                                            <i class="fa-solid fa-user"></i>

                                        </div>
                                    @endif

                                    <div class="profile-online-dot"></div>

                                </div>


                                <div class="profile-main-info">

                                    <span class="profile-label">
                                        <i class="fa-solid fa-user"></i>
                                        လယ်သမား
                                    </span>

                                    <h3>
                                        {{ $farmer_crop[0]->farmer_name }}
                                    </h3>

                                    <span class="profile-role">
                                        <i class="fa-solid fa-wheat-awn"></i>
                                        စိုက်ပျိုးသူ
                                    </span>

                                </div>

                            </div>


                            <div class="profile-information">

                                {{-- EMAIL --}}
                                <div class="farmer-info-item">

                                    <div class="info-icon email-icon">

                                        <i class="fa-solid fa-envelope"></i>

                                    </div>

                                    <div>

                                        <span>
                                            အီးမေးလ်
                                        </span>

                                        <strong>
                                            {{ $farmer_crop[0]->email ?? 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                </div>



                                {{-- ADDRESS --}}
                                <div class="farmer-info-item">

                                    <div class="info-icon address-icon">

                                        <i class="fa-solid fa-location-dot"></i>

                                    </div>

                                    <div>

                                        <span>
                                            လိပ်စာ
                                        </span>

                                        <strong>
                                            {{ $farmer_crop[0]->userAddress ?? 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                </div>



                                {{-- TOWNSHIP --}}
                                <div class="farmer-info-item">

                                    <div class="info-icon township-icon">

                                        <i class="fa-solid fa-map-location-dot"></i>

                                    </div>

                                    <div>

                                        <span>
                                            မြို့နယ်
                                        </span>

                                        <strong>
                                            {{ $farmer_crop[0]->userTownship ?? 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- STATE REGION --}}
                                <div class="farmer-info-item">

                                    <div class="info-icon region-icon">

                                        <i class="fa-solid fa-map"></i>

                                    </div>

                                    <div>

                                        <span>
                                            တိုင်းဒေသကြီး / ပြည်နယ်
                                        </span>

                                        <strong>
                                            {{ $farmer_crop[0]->userStateRegion ?? 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                FARM INFORMATION
            ====================================================== --}}

                    <div class="col-xl-7 col-lg-6">

                        <div class="farm-information-card">

                            <div class="farm-card-header">

                                <div class="farm-header-icon">

                                    <i class="fa-solid fa-wheat-awn"></i>

                                </div>

                                <div>

                                    <h4>
                                        စိုက်ခင်းအချက်အလက်
                                    </h4>

                                    <p>
                                        လယ်သမား၏ စိုက်ခင်းနှင့် စိုက်ပျိုးမှုဆိုင်ရာ
                                        အချက်အလက်များ
                                    </p>

                                </div>

                            </div>


                            <div class="farm-image-section">

                                @if (!empty($farmer_crop[0]->farmImage))
                                    <img src="{{ asset('FarmerImages/' . $farmer_crop[0]->farmImage) }}" alt="စိုက်ခင်း"
                                        class="farm-detail-image">
                                @else
                                    <div class="farm-image-placeholder">

                                        <i class="fa-solid fa-mountain-sun"></i>

                                        <span>
                                            စိုက်ခင်းပုံ မရှိပါ
                                        </span>

                                    </div>
                                @endif


                                <div class="farm-image-overlay">

                                    <div>

                                        <i class="fa-solid fa-leaf"></i>

                                        စိုက်ခင်း

                                    </div>

                                </div>

                            </div>


                            <div class="farm-data-grid">

                                {{-- CROP --}}
                                <div class="farm-data-item">

                                    <div class="farm-data-icon crop-icon">

                                        <i class="fa-solid fa-seedling"></i>

                                    </div>

                                    <div>

                                        <span>
                                            သီးနှံ
                                        </span>

                                        <strong>
                                            {{ $farmer_crop[0]->name ?? 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- FARM SIZE --}}
                                <div class="farm-data-item">

                                    <div class="farm-data-icon size-icon">

                                        <i class="fa-solid fa-ruler-combined"></i>

                                    </div>

                                    <div>

                                        <span>
                                            စိုက်ခင်းအကျယ်အဝန်း
                                        </span>

                                        <strong>
                                            {{ $farmer_crop[0]->farm_size_acre ?? 'မရှိပါ' }}
                                            ဧက
                                        </strong>

                                    </div>

                                </div>


                                {{-- PLANTING DATE --}}
                                <div class="farm-data-item">

                                    <div class="farm-data-icon date-icon">

                                        <i class="fa-solid fa-calendar-days"></i>

                                    </div>

                                    <div>

                                        <span>
                                            စိုက်ပျိုးသည့်ရက်
                                        </span>

                                        <strong>
                                            {{ $farmer_crop[0]->planting_date ?? 'မရှိပါ' }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- QUANTITY --}}
                                <div class="farm-data-item">

                                    <div class="farm-data-icon quantity-icon">

                                        <i class="fa-solid fa-weight-hanging"></i>

                                    </div>

                                    <div>

                                        <span>
                                            စုစုပေါင်းထွက်ရှိမည့်ပမာဏ
                                        </span>

                                        <strong>
                                            {{ $farmer_crop[0]->total_quantity ?? 'မရှိပါ' }}
                                            @if ($farmer_crop[0]->unit == 'basket')
                                                တင်း
                                            @elseif ($farmer_crop[0]->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($farmer_crop[0]->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($farmer_crop[0]->unit == 'ton')
                                                တန်
                                            @endif
                                        </strong>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- =========================================================
            LOCATION TITLE
        ========================================================== --}}

                <div class="location-section-title">

                    <div class="location-title-icon">

                        <i class="fa-solid fa-map-location-dot"></i>

                    </div>

                    <div>

                        <h3>
                            တည်နေရာအချက်အလက်
                        </h3>

                        <p>
                            လယ်သမား၏ တည်နေရာနှင့် စိုက်ခင်းတည်နေရာကို မြေပုံပေါ်တွင်
                            ကြည့်ရှုနိုင်ပါသည်။
                        </p>

                    </div>

                </div>



                {{-- =========================================================
            TWO MAPS
        ========================================================== --}}

                <div class="row g-4">

                    {{-- =====================================================
                FARMER LOCATION MAP
            ====================================================== --}}

                    <div class="col-lg-6">

                        <div class="location-map-card">

                            <div class="map-card-header">

                                <div class="map-title-wrapper">

                                    <div class="map-icon farmer-map-icon">

                                        <i class="fa-solid fa-user-location"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            လယ်သမားတည်နေရာ
                                        </h4>

                                        <span>
                                            လယ်သမား၏ ကိုယ်ပိုင်တည်နေရာ
                                        </span>

                                    </div>

                                </div>


                                <span class="map-badge farmer-badge">

                                    <i class="fa-solid fa-location-dot"></i>

                                    လယ်သမား

                                </span>

                            </div>


                            <div id="profileLocationMap" class="profile-location-map"></div>


                            <div class="map-coordinate-footer">

                                <div>

                                    <span>
                                        လတ္တီကျု
                                    </span>

                                    <strong>
                                        {{ $farmer_crop[0]->userLatitudeMM ?? 'မရှိပါ' }}
                                    </strong>

                                </div>

                                <div>

                                    <span>
                                        လောင်ဂျီကျု
                                    </span>

                                    <strong>
                                        {{ $farmer_crop[0]->userLongitudeMM ?? 'မရှိပါ' }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- =====================================================
                FARM LOCATION MAP
            ====================================================== --}}

                    <div class="col-lg-6">

                        <div class="location-map-card">

                            <div class="map-card-header">

                                <div class="map-title-wrapper">

                                    <div class="map-icon farm-map-icon">

                                        <i class="fa-solid fa-seedling"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            စိုက်ခင်းတည်နေရာ
                                        </h4>

                                        <span>
                                            လယ်သမား၏ စိုက်ပျိုးမြေတည်နေရာ
                                        </span>

                                    </div>

                                </div>


                                <span class="map-badge farm-badge">

                                    <i class="fa-solid fa-location-dot"></i>

                                    စိုက်ခင်း

                                </span>

                            </div>


                            <div class="farm-map" data-lat="{{ $farmer_crop[0]->farmerLatitude }}"
                                data-lng="{{ $farmer_crop[0]->farmerLongitude }}"></div>


                            <div class="map-coordinate-footer">

                                <div>

                                    <span>
                                        လတ္တီကျု
                                    </span>

                                    <strong>
                                        {{ $farmer_crop[0]->farmerLatitudeMM ?? 'မရှိပါ' }}
                                    </strong>

                                </div>

                                <div>

                                    <span>
                                        လောင်ဂျီကျု
                                    </span>

                                    <strong>
                                        {{ $farmer_crop[0]->farmerLongitudeMM ?? 'မရှိပါ' }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                <h3>ရိတ်သိမ်းမှုစာရင်း</h3>
                <form action="" method="get">
                    <div class="input-group">
                        <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class=" btn bg-dark text-white"> <i
                                class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="default-table-area mx-minus-1 table-to-do-list">
                <div class="table-responsive">
                    <table class="table align-middle w-100">
                        <thead>
                            <tr>
                                <th class="fw-medium" scope="col">
                                    ရိတ်သိမ်းသည့်ရက်စွဲ
                                </th>
                                <th class="fw-medium" scope="col">
                                    ရိတ်သိမ်းရရှိသည့် အရေအတွက်
                                </th>
                                <th class="fw-medium" scope="col">
                                    မှတ်ချက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($harvest as $item)
                                <tr>
                                    <td class="text-body">
                                        {{ $item->harvest_date }}
                                    </td>
                                    <td class="text-body">
                                        {{ $item->quantity }}
                                        @if ($item->unit == 'basket')
                                            တင်း
                                        @elseif ($item->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($item->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($item->unit == 'ton')
                                            တန်
                                        @endif
                                    </td>
                                    <td class="text-secondary">
                                        {{ $item->notes }}
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div> --}}

        {{-- ============================================================
    HARVEST RECORD SECTION
============================================================ --}}

        <div class="harvest-page">

            <div class="container-fluid py-4">

                {{-- =====================================================
            HEADER
        ====================================================== --}}

                <div class="harvest-header">

                    <div class="harvest-header-content">

                        <div class="harvest-header-icon">
                            <i class="fa-solid fa-wheat-awn"></i>
                        </div>

                        <div>

                            <span class="harvest-header-label">
                                <i class="fa-solid fa-clock-rotate-left"></i>
                                လယ်သမား ရိတ်သိမ်းမှတ်တမ်း
                            </span>

                            <h2>
                                ရိတ်သိမ်းစာရင်း
                            </h2>

                            <p>
                                လယ်သမားမှ ရိတ်သိမ်းပြီးသား
                                ထွက်ကုန်ပမာဏနှင့် ရိတ်သိမ်းမှတ်တမ်းများ
                            </p>

                        </div>

                    </div>


                    {{-- TOTAL RECORD --}}

                    <div class="harvest-record-count">

                        <div class="record-count-icon">

                            <i class="fa-solid fa-list-check"></i>

                        </div>

                        <div>

                            <span>
                                ရိတ်သိမ်းမှတ်တမ်း
                            </span>

                            <strong>
                                {{ $harvest->total() }}
                            </strong>

                            <small>
                                ကြိမ်
                            </small>

                        </div>

                    </div>

                </div>


                {{-- =====================================================
            HARVEST LIST
        ====================================================== --}}

                <div class="harvest-list-wrapper">

                    @forelse ($harvest as $index => $item)
                        <div class="harvest-record-card" style="--delay: {{ $index * 0.08 }}s;">

                            {{-- =================================================
                        LEFT DATE
                    ================================================== --}}

                            <div class="harvest-date-box">

                                <div class="harvest-date-icon">

                                    <i class="fa-solid fa-calendar-days"></i>

                                </div>

                                <span>
                                    ရိတ်သိမ်းသည့်ရက်
                                </span>

                                <strong>
                                    {{ $item->harvest_date }}
                                </strong>

                            </div>


                            {{-- =================================================
                        RECORD CONTENT
                    ================================================== --}}

                            <div class="harvest-record-content">

                                <div class="harvest-record-top">

                                    <div>

                                        <span class="harvest-number">
                                            ရိတ်သိမ်းမှတ်တမ်း
                                            #{{ $harvest->firstItem() + $index }}
                                        </span>

                                        <h4>

                                            <i class="fa-solid fa-seedling"></i>

                                            ရိတ်သိမ်းထွက်ကုန်

                                        </h4>

                                    </div>


                                    <div class="harvest-status">

                                        <span class="status-dot"></span>

                                        ရိတ်သိမ်းပြီး

                                    </div>

                                </div>


                                {{-- =================================================
                            QUANTITY INFORMATION
                        ================================================== --}}

                                <div class="harvest-data-row">


                                    {{-- QUANTITY --}}

                                    <div class="harvest-data-box quantity-box">

                                        <div class="harvest-data-icon">

                                            <i class="fa-solid fa-weight-hanging"></i>

                                        </div>

                                        <div>

                                            <span>
                                                ရိတ်သိမ်းပမာဏ
                                            </span>

                                            <strong>
                                                {{ $item->quantity ?? '၀' }}
                                                @if ($item->unit == 'basket')
                                                    တင်း
                                                @elseif ($item->unit == 'viss')
                                                    ပိဿာ
                                                @elseif ($item->unit == 'kg')
                                                    ကီလိုဂရမ်
                                                @elseif ($item->unit == 'ton')
                                                    တန်
                                                @endif
                                            </strong>

                                        </div>

                                    </div>


                                    {{-- UNIT --}}

                                    {{-- <div class="harvest-data-box unit-box">

                                        <div class="harvest-data-icon">

                                            <i class="fa-solid fa-scale-balanced"></i>

                                        </div>

                                        <div>

                                            <span>
                                                ယူနစ်
                                            </span>

                                            <strong>
                                                {{ $item->unit ?? 'မရှိပါ' }}
                                            </strong>

                                        </div>

                                    </div> --}}


                                    {{-- TOTAL QUANTITY --}}

                                    <div class="harvest-data-box total-box">

                                        <div class="harvest-data-icon">

                                            <i class="fa-solid fa-chart-column"></i>

                                        </div>

                                        <div>

                                            <span>
                                                စုစုပေါင်း ရိတ်သိမ်းပမာဏ
                                            </span>

                                            <strong>
                                                {{ $item->total_quantity ?? '၀' }}
                                                @if ($item->unit == 'basket')
                                                    တင်း
                                                @elseif ($item->unit == 'viss')
                                                    ပိဿာ
                                                @elseif ($item->unit == 'kg')
                                                    ကီလိုဂရမ်
                                                @elseif ($item->unit == 'ton')
                                                    တန်
                                                @endif
                                            </strong>

                                        </div>

                                    </div>

                                </div>


                                {{-- =================================================
                            NOTES
                        ================================================== --}}

                                @if (!empty($item->notes))
                                    <div class="harvest-note">

                                        <div class="note-icon">

                                            <i class="fa-solid fa-note-sticky"></i>

                                        </div>

                                        <div>

                                            <span>
                                                မှတ်ချက်
                                            </span>

                                            <p>
                                                {{ $item->notes }}
                                            </p>

                                        </div>

                                    </div>
                                @else
                                    <div class="harvest-note no-note">

                                        <div class="note-icon">

                                            <i class="fa-regular fa-note-sticky"></i>

                                        </div>

                                        <div>

                                            <span>
                                                မှတ်ချက်
                                            </span>

                                            <p>
                                                မှတ်ချက်မရှိပါ
                                            </p>

                                        </div>

                                    </div>
                                @endif

                            </div>

                        </div>

                    @empty

                        {{-- =================================================
                    EMPTY STATE
                ================================================== --}}

                        <div class="harvest-empty">

                            <div class="empty-animation">

                                <div class="empty-circle">

                                    <i class="fa-solid fa-wheat-awn"></i>

                                </div>

                            </div>

                            <h3>
                                ရိတ်သိမ်းစာရင်း မရှိသေးပါ
                            </h3>

                            <p>
                                ဒီစိုက်ခင်းအတွက် လယ်သမားမှ ရိတ်သိမ်းထားသော
                                မှတ်တမ်း မတွေ့ရှိပါ။
                            </p>

                        </div>
                    @endforelse

                </div>


                {{-- =====================================================
            PAGINATION
        ====================================================== --}}

                @if ($harvest->hasPages())
                    <div class="harvest-pagination">

                        {{ $harvest->links() }}

                    </div>
                @endif

            </div>

        </div>

    </div>
@endsection

@section('MapJs')
    <script>
        // ============================================================
        // FARMER PROFILE LOCATION
        // userLatitude / userLongitude
        // လယ်သမား၏ ကိုယ်ပိုင်တည်နေရာ
        // ============================================================

        const profileLatitude =
            @json($farmer_crop[0]->userLatitude ?? null);

        const profileLongitude =
            @json($farmer_crop[0]->userLongitude ?? null);


        // ============================================================
        // CHECK LOCATION
        // ============================================================

        const hasProfileLocation =
            profileLatitude !== null &&
            profileLongitude !== null &&
            profileLatitude !== '' &&
            profileLongitude !== '' &&
            !isNaN(parseFloat(profileLatitude)) &&
            !isNaN(parseFloat(profileLongitude));


        // ============================================================
        // CREATE MAP
        // ============================================================

        if (hasProfileLocation) {

            const latitude =
                parseFloat(profileLatitude);

            const longitude =
                parseFloat(profileLongitude);


            console.log(
                'Farmer Latitude:',
                latitude
            );

            console.log(
                'Farmer Longitude:',
                longitude
            );


            // ========================================================
            // CREATE MAP
            // ========================================================

            const profileMap =
                L.map(
                    'profileLocationMap', {
                        zoomControl: true,

                        attributionControl: true,

                        dragging: true,

                        scrollWheelZoom: true,

                        doubleClickZoom: true,

                        touchZoom: true
                    }
                );


            // ========================================================
            // OPEN STREET MAP
            // ========================================================

            L.tileLayer(

                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',

                {

                    maxZoom: 19,

                    attribution: '&copy; OpenStreetMap contributors'

                }

            ).addTo(profileMap);


            // ========================================================
            // SET VIEW
            // ========================================================

            profileMap.setView(

                [
                    latitude,
                    longitude
                ],

                17

            );


            // ========================================================
            // FARMER LOCATION ICON
            // ========================================================

            const profileLocationIcon =
                L.divIcon({

                    className: 'custom-profile-marker',

                    html: `

                    <div class="profile-marker-wrapper">

                        <div class="profile-marker">

                            <i class="
                                fa-solid
                                fa-user
                            "></i>

                        </div>

                    </div>

                `,

                    iconSize: [
                        70,
                        70
                    ],

                    iconAnchor: [
                        35,
                        63
                    ],

                    popupAnchor: [
                        0,
                        -60
                    ]

                });


            // ========================================================
            // MARKER
            // ========================================================

            const profileMarker =
                L.marker(

                    [
                        latitude,
                        longitude
                    ],

                    {

                        icon: profileLocationIcon,

                        zIndexOffset: 1000

                    }

                ).addTo(profileMap);


            // ========================================================
            // POPUP
            // ========================================================

            profileMarker.bindPopup(`

            <div style="
                min-width:240px;
                text-align:center;
                padding:8px;
            ">

                <div style="
                    color:#2563eb;
                    font-size:16px;
                    font-weight:700;
                    margin-bottom:10px;
                ">

                    <i class="
                        fa-solid
                        fa-user-location
                    "></i>

                    လယ်သမားတည်နေရာ

                </div>


                <hr style="
                    margin:8px 0;
                ">


                <div style="
                    text-align:left;
                    font-size:13px;
                    line-height:1.8;
                    color:#555;
                ">

                    <div>

                        <strong>
                            လတ္တီကျု
                        </strong>

                        <br>

                        ${latitude.toFixed(7)}

                    </div>


                    <div>

                        <strong>
                            လောင်ဂျီကျု
                        </strong>

                        <br>

                        ${longitude.toFixed(7)}

                    </div>

                </div>

            </div>

        `);


            // ========================================================
            // OPEN POPUP
            // ========================================================

            profileMarker.openPopup();


            // ========================================================
            // INVALIDATE SIZE
            // ========================================================

            setTimeout(function() {

                profileMap.invalidateSize(true);

            }, 300);


            setTimeout(function() {

                profileMap.invalidateSize(true);

            }, 1000);


            // ========================================================
            // WINDOW RESIZE
            // ========================================================

            window.addEventListener(
                'resize',
                function() {

                    profileMap.invalidateSize(true);

                }
            );


        } else {

            // ========================================================
            // LOCATION NOT FOUND
            // ========================================================

            document.getElementById(
                'profileLocationMap'
            ).innerHTML = `

            <div class="
                d-flex
                align-items-center
                justify-content-center
                h-100
            ">

                <div class="text-center text-muted">

                    <i class="
                        fa-solid
                        fa-location-crosshairs
                        fs-2
                        mb-2
                    "></i>

                    <div>
                        လယ်သမားတည်နေရာ မရှိပါ
                    </div>

                </div>

            </div>

        `;

        }


        //farmMap

        document.addEventListener(
            'DOMContentLoaded',
            function() {


                // =====================================================
                // ALL FARM MAPS
                // =====================================================

                const mapElements =
                    document.querySelectorAll(
                        '.farm-map'
                    );


                mapElements.forEach(
                    function(
                        mapElement,
                        index
                    ) {


                        // =================================================
                        // GET LATITUDE
                        // =================================================

                        const lat =
                            parseFloat(
                                mapElement.getAttribute(
                                    'data-lat'
                                )
                            );


                        // =================================================
                        // GET LONGITUDE
                        // =================================================

                        const lng =
                            parseFloat(
                                mapElement.getAttribute(
                                    'data-lng'
                                )
                            );


                        console.log(
                            'Farm Map:',
                            index + 1,
                            'Latitude:',
                            lat,
                            'Longitude:',
                            lng
                        );


                        // =================================================
                        // CHECK LOCATION
                        // =================================================

                        if (
                            isNaN(lat) ||
                            isNaN(lng)
                        ) {

                            mapElement.innerHTML = `

                            <div class="
                                d-flex
                                align-items-center
                                justify-content-center
                                h-100
                            ">

                                <div class="
                                    text-center
                                    text-muted
                                ">

                                    <i class="
                                        fa-solid
                                        fa-location-crosshairs
                                        fs-2
                                        mb-2
                                    "></i>

                                    <div>
                                        စိုက်ခင်းတည်နေရာ မရှိပါ
                                    </div>

                                </div>

                            </div>

                        `;

                            return;

                        }


                        // =================================================
                        // CREATE MAP
                        // =================================================

                        const farmMap =
                            L.map(
                                mapElement, {
                                    zoomControl: true
                                }
                            );


                        // =================================================
                        // SET VIEW
                        // =================================================

                        farmMap.setView(

                            [
                                lat,
                                lng
                            ],

                            16

                        );


                        // =================================================
                        // ESRI SATELLITE
                        // =================================================

                        L.tileLayer(

                            'https://server.arcgisonline.com/' +
                            'ArcGIS/rest/services/' +
                            'World_Imagery/MapServer/tile/{z}/{y}/{x}',

                            {

                                maxZoom: 19,

                                attribution: 'Tiles © Esri'

                            }

                        ).addTo(farmMap);


                        // =================================================
                        // FARM ICON
                        // =================================================

                        const farmIcon =
                            L.divIcon({

                                className: 'farm-location-marker',

                                html: `

                                <div class="
                                    farm-marker-pulse
                                ">

                                    <div class="
                                        farm-marker
                                    ">

                                        <i class="
                                            fa-solid
                                            fa-seedling
                                        "></i>

                                    </div>

                                </div>

                            `,

                                iconSize: [
                                    50,
                                    50
                                ],

                                iconAnchor: [
                                    25,
                                    45
                                ]

                            });


                        // =================================================
                        // CREATE MARKER
                        // =================================================

                        const marker =
                            L.marker(

                                [
                                    lat,
                                    lng
                                ],

                                {
                                    icon: farmIcon
                                }

                            ).addTo(
                                farmMap
                            );


                        // =================================================
                        // POPUP
                        // =================================================

                        marker.bindPopup(`

                        <div style="
                            min-width:220px;
                            text-align:center;
                            padding:8px;
                        ">

                            <div style="
                                font-size:16px;
                                font-weight:700;
                                color:#16a34a;
                                margin-bottom:10px;
                            ">

                                <i class="
                                    fa-solid
                                    fa-seedling
                                "></i>

                                စိုက်ခင်းတည်နေရာ

                            </div>


                            <hr>


                            <div style="
                                text-align:left;
                                font-size:13px;
                                line-height:1.8;
                            ">

                                <div>

                                    <strong>
                                        လတ္တီကျု
                                    </strong>

                                    <br>

                                    ${lat.toFixed(7)}

                                </div>


                                <div>

                                    <strong>
                                        လောင်ဂျီကျု
                                    </strong>

                                    <br>

                                    ${lng.toFixed(7)}

                                </div>

                            </div>

                        </div>

                    `);


                        // =================================================
                        // INVALIDATE SIZE
                        // =================================================

                        setTimeout(
                            function() {

                                farmMap.invalidateSize(
                                    true
                                );

                            },
                            300
                        );


                        setTimeout(
                            function() {

                                farmMap.invalidateSize(
                                    true
                                );

                            },
                            1000
                        );


                        // =================================================
                        // WINDOW RESIZE
                        // =================================================

                        window.addEventListener(
                            'resize',
                            function() {

                                farmMap.invalidateSize(
                                    true
                                );

                            }
                        );

                    }
                );

            }
        );
    </script>
@endsection
