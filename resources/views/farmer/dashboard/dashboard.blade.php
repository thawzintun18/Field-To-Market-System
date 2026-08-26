@extends('farmer.layout.main')

@section('content')
    <!-- Hero Section -->
    <section id="hero" class="hero-section">

        <div class="hero-overlay"></div>

        <div class="container position-relative">

            <!-- ================= HERO CONTENT ================= -->
            <div class="row align-items-center hero-main">

                <!-- LEFT -->
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="1000">

                    <div class="hero-content-box">

                        <span class="hero-badge">
                            <i class="bi bi-leaf-fill"></i>
                            Field To Market System
                        </span>

                        <h1>
                            မြန်မာ့လယ်ယာထွက်ကုန်
                            <span>အဝယ်ဒိုင်နှင့်</span>
                            Supply Chain Traceability System
                        </h1>

                        <p>
                            Field to Market Farmer Dashboard မှ ကြိုဆိုပါသည်။
                            ဤစနစ်သည် လယ်သမားများအတွက် စိုက်ပျိုးရေးအချက်အလက်များကို
                            လွယ်ကူစွာ မှတ်တမ်းတင်နိုင်ရန်နှင့် လယ်ယာစီမံခန့်ခွဲမှုကို
                            ပိုမိုထိရောက်စေရန် ရည်ရွယ်ဖန်တီးထားပါသည်။
                        </p>

                        <p>
                            သင့်လယ်ယာအချက်အလက်များကို ဖြည့်သွင်းပြီး
                            တည်တံ့ခိုင်မြဲသော စိုက်ပျိုးရေးဆီသို့
                            အတူတကွ လျှောက်လှမ်းကြပါစို့။
                        </p>

                        <div class="hero-buttons">

                            <a href="{{ route('farmer#directPage') }}" class="hero-btn hero-btn-primary">
                                <span>
                                    သင်၏ စိုက်ပျိုးရေးခရီးစဉ်ကို
                                    <br>
                                    ယနေ့ပင် စတင်လိုက်ပါ
                                </span>
                                <i class="bi bi-arrow-right"></i>
                            </a>

                            <a href="https://youtu.be/N9HQB7RCdB0?si=gDNJku0UAc9YZMSs"
                                class="hero-btn hero-btn-secondary glightbox">

                                <i class="bi bi-play-circle-fill"></i>

                                <span>
                                    Watch Our Story
                                </span>

                            </a>

                        </div>

                    </div>

                </div>


                <!-- RIGHT -->
                <div class="col-lg-6 mt-5 mt-lg-0" data-aos="fade-left" data-aos-duration="1000" data-aos-delay="200">

                    <div class="hero-image-wrapper">

                        <div class="image-decoration image-decoration-1"></div>
                        <div class="image-decoration image-decoration-2"></div>

                        <img src="{{ asset('Image/farm2.jpg') }}" alt="Farm" class="hero-farm-image">

                        <!-- Floating Statistics -->
                        <div class="floating-stat floating-stat-1">

                            <div class="stat-icon bg-success">
                                <i class="bi bi-people-fill text-white"></i>
                            </div>

                            <div>
                                <strong> {{ $totalFarmers ?? 'မရှိသေးပါ' }} ယောက် </strong>
                                <span>မှတ်ပုံတင်ထားသော<br>လယ်သမားများ</span>
                            </div>

                        </div>


                        <div class="floating-stat floating-stat-2">

                            <div class="stat-icon bg-warning">
                                <i class="bi bi-flower1"></i>
                            </div>

                            <div>
                                <strong>{{ $farmSizeMM ?? 'မရှိသေးပါ' }} ဧက</strong>
                                <span>စီမံခန့်ခွဲနေသော<br>လယ်ယာ</span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ================= REGISTER CARDS ================= -->

            <div class="register-section" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">

                <div class="text-center register-title">

                    <span>
                        <i class="bi bi-stars"></i>
                        Platform မှာ ပါဝင်လိုက်ပါ
                        <i class="bi bi-stars"></i>
                    </span>

                    <h3>
                        သင့်လုပ်ငန်းအတွက် အခန်းကဏ္ဍတစ်ခုကို ရွေးချယ်ပါ
                    </h3>

                </div>


                <div class="row g-4 justify-content-center">


                    <!-- ================= BROKER ================= -->
                    @if (!$station)
                        <div class="col-md-6 col-lg-4">

                            <div class="register-card broker-card">

                                <div class="register-image">

                                    <img src="{{ asset('Image/Broker.jpg') }}" alt="Broker">

                                    <div class="register-icon">
                                        <i class="bi bi-shop"></i>
                                    </div>

                                </div>

                                <div class="register-content">

                                    <span class="small-label">
                                        Buying Station
                                    </span>

                                    <h4>
                                        အဝယ်ဒိုင် လုပ်ရန်
                                    </h4>

                                    <p>
                                        လယ်သမားများထံမှ လယ်ယာထွက်ကုန်များ
                                        ဝယ်ယူပြီး စီမံခန့်ခွဲနိုင်ပါသည်။
                                    </p>

                                    <a href="{{ route('buying_station#directPage') }}" class="register-btn">

                                        Register Form ဖြည့်ပါ

                                        <i class="bi bi-arrow-right"></i>

                                    </a>

                                </div>

                            </div>

                        </div>
                    @endif


                    <!-- ================= DRIVER ================= -->

                    <div class="col-md-6 col-lg-4">

                        <div class="register-card driver-card">

                            <div class="register-image">

                                <img src="{{ asset('Image/Driver.jpg') }}" alt="Driver">

                                <div class="register-icon">
                                    <i class="bi bi-truck"></i>
                                </div>

                            </div>

                            <div class="register-content">

                                <span class="small-label">
                                    Transportation
                                </span>

                                <h4>
                                    ယာဉ်မောင်း လုပ်ရန်
                                </h4>

                                <p>
                                    လယ်ယာထွက်ကုန်များကို သတ်မှတ်ထားသော
                                    နေရာများသို့ ပို့ဆောင်ပေးနိုင်ပါသည်။
                                </p>

                                <a href="{{ route('driver#directPage') }}" class="register-btn">

                                    Register Form ဖြည့်ပါ

                                    <i class="bi bi-arrow-right"></i>

                                </a>

                            </div>

                        </div>

                    </div>


                    <!-- ================= BUYER ================= -->

                    @if (!$buyer)
                        <div class="col-md-6 col-lg-4">

                            <div class="register-card buyer-card">

                                <div class="register-image">

                                    <img src="{{ asset('Image/Buyer.jpg') }}" alt="Buyer">

                                    <div class="register-icon">
                                        <i class="bi bi-building"></i>
                                    </div>

                                </div>

                                <div class="register-content">

                                    <span class="small-label">
                                        Company / Buyer
                                    </span>

                                    <h4>
                                        ကုမ္ပဏီ လုပ်ရန်
                                    </h4>

                                    <p>
                                        လယ်ယာထွက်ကုန်များကို မှာယူပြီး
                                        Supply Chain အတွင်း ပါဝင်နိုင်ပါသည်။
                                    </p>

                                    <a href="{{ route('buyer#directPage') }}" class="register-btn">

                                        Register Form ဖြည့်ပါ

                                        <i class="bi bi-arrow-right"></i>

                                    </a>

                                </div>

                            </div>

                        </div>
                    @endif

                </div>

            </div>

        </div>

    </section>
    <!-- /Hero Section -->

    <div class="container">
        <div class="farmer-dashboard">

            <!-- =====================================================
                                         FINANCIAL CARDS
                                    ====================================================== -->

            <div class="row g-4 mb-4">


                <!-- TOTAL INCOME -->

                <div class="col-md-6 col-xl-4">

                    <div class="farmer-finance income">

                        <div class="finance-top">

                            <div class="finance-icon">

                                <i class="bi bi-wallet2"></i>

                            </div>

                            <span class="finance-label">
                                ရရှိငွေစုစုပေါင်း
                            </span>

                        </div>


                        <div class="finance-number">

                            {{ $totalIncomeMM }}

                            <small>ကျပ်</small>

                        </div>


                        <p>
                            စိုက်ခင်းများမှ ရရှိထားသော
                            ငွေပေးချေမှုစုစုပေါင်း
                        </p>


                        <div class="finance-shape shape-one"></div>
                        <div class="finance-shape shape-two"></div>

                    </div>

                </div>



                <!-- TOTAL EXPENSE -->

                <div class="col-md-6 col-xl-4">

                    <div class="farmer-finance expense">

                        <div class="finance-top">

                            <div class="finance-icon">

                                <i class="bi bi-receipt"></i>

                            </div>

                            <span class="finance-label">
                                ကုန်ကျစရိတ်စုစုပေါင်း
                            </span>

                        </div>


                        <div class="finance-number">

                            {{ $totalExpenseMM }}

                            <small>ကျပ်</small>

                        </div>


                        <p>
                            စိုက်ပျိုးရေးအတွက်
                            ကုန်ကျထားသောငွေ
                        </p>


                        <div class="finance-shape shape-one"></div>
                        <div class="finance-shape shape-two"></div>

                    </div>

                </div>



                <!-- PROFIT -->

                <div class="col-md-6 col-xl-4">

                    <div class="farmer-finance profit">

                        <div class="finance-top">

                            <div class="finance-icon">

                                <i class="bi bi-graph-up-arrow"></i>

                            </div>

                            <span class="finance-label">
                                အမြတ် / အရှုံး
                            </span>

                        </div>


                        <div class="finance-number">

                            {{ $profitMM }}

                            <small>ကျပ်</small>

                        </div>


                        <p>
                            ရရှိငွေမှ ကုန်ကျစရိတ်
                            နုတ်ပြီးကျန်ငွေ
                        </p>


                        <div class="finance-shape shape-one"></div>
                        <div class="finance-shape shape-two"></div>

                    </div>

                </div>

            </div>



            <!-- =====================================================
                                         FARM OVERVIEW
                                    ====================================================== -->

            <div class="row g-4 mb-4">


                <!-- TOTAL FARM -->

                <div class="col-md-6 col-xl-3">

                    <div class="farmer-mini-card farm-card">

                        <div class="mini-icon">

                            <i class="bi bi-tree"></i>

                        </div>

                        <div>

                            <span>
                                စိုက်ခင်းတွင် စိုက်ပျိုးထားသော သီးနှံစုစုပေါင်း
                            </span>

                            <h3>
                                {{ $totalCrops }}
                            </h3>


                        </div>

                    </div>

                </div>



                <!-- FARM SIZE -->

                <div class="col-md-6 col-xl-3">

                    <div class="farmer-mini-card size-card">

                        <div class="mini-icon">

                            <i class="bi bi-bounding-box"></i>

                        </div>

                        <div>

                            <span>
                                လယ်ယာဧရိယာ
                            </span>

                            <h3>
                                {{ $farmSizeMM }} ဧက
                            </h3>

                        </div>

                    </div>

                </div>



                <!-- READY TO SELL -->

                <div class="col-md-6 col-xl-3">

                    <div class="farmer-mini-card ready-card">

                        <div class="mini-icon">

                            <i class="bi bi-basket2"></i>

                        </div>

                        <div>

                            <span>
                                ရောင်းရန်အဆင်သင့်သီးနှံစုစုပေါင်း
                            </span>

                            <h3>
                                {{ $readyToSellCrops }}
                            </h3>

                        </div>

                    </div>

                </div>



                <!-- HARVESTED -->

                <div class="col-md-6 col-xl-3">

                    <div class="farmer-mini-card harvest-card">

                        <div class="mini-icon">

                            <i class="bi bi-check2-circle"></i>

                        </div>

                        <div>

                            <span>
                                ရိတ်သိမ်းပြီးသီးနှံစုစုပေါင်း
                            </span>

                            <h3>
                                {{ $harvestedCrops }}
                            </h3>

                        </div>

                    </div>

                </div>

            </div>



            <!-- =====================================================
                                         CROP STATUS
                                    ====================================================== -->

            <div class="row g-4 mb-4">


                <div class="col-lg-7">

                    <div class="farmer-section-card">

                        <div class="section-title">

                            <div>

                                <h5>
                                    🌱 စိုက်ခင်းအခြေအနေ
                                </h5>

                                <p>
                                    လက်ရှိစိုက်ပျိုးနေသော စိုက်ခင်းများ
                                </p>

                            </div>

                            <div class="section-title-icon">

                                <i class="bi bi-bar-chart-line"></i>

                            </div>

                        </div>


                        <div class="crop-status-list">


                            <div class="crop-status-row">

                                <div class="status-left">

                                    <span class="status-dot planted"></span>

                                    <span>
                                        စိုက်ပျိုးထားသည်
                                    </span>

                                </div>

                                <strong>
                                    {{ $plantedCrops }}
                                </strong>

                            </div>


                            <div class="crop-status-row">

                                <div class="status-left">

                                    <span class="status-dot growing"></span>

                                    <span>
                                        ကြီးထွားနေသည်
                                    </span>

                                </div>

                                <strong>
                                    {{ $growingCrops }}
                                </strong>

                            </div>

                            <div class="crop-status-row">

                                <div class="status-left">

                                    <span class="status-dot harvested"></span>

                                    <span>
                                        ရိတ်သိမ်းပြီး
                                    </span>

                                </div>

                                <strong>
                                    {{ $harvestedCrops }}
                                </strong>

                            </div>

                            <div class="crop-status-row">

                                <div class="status-left">

                                    <span class="status-dot ready"></span>

                                    <span>
                                        ရောင်းရန်အဆင်သင့်
                                    </span>

                                </div>

                                <strong>
                                    {{ $readyToSellCrops }}
                                </strong>

                            </div>

                            <div class="crop-status-row">

                                <div class="status-left">

                                    <span class="status-dot sold"></span>

                                    <span>
                                        ရောင်းပြီး
                                    </span>

                                </div>

                                <strong>
                                    {{ $soldCrops }}
                                </strong>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- PROFIT SUMMARY -->

                <div class="col-lg-5">

                    <div class="farmer-profit-box">

                        <div class="profit-box-icon">

                            <i class="bi bi-piggy-bank"></i>

                        </div>

                        <span>
                            လက်ရှိအမြတ် / အရှုံး
                        </span>

                        <h2 class=" text-white">
                            {{ $profitMM }}
                            <small>ကျပ်</small>
                        </h2>

                        @if ($profit >= 0)
                            <div class="profit-badge positive">

                                <i class="bi bi-arrow-up"></i>

                                အမြတ်ရရှိနေသည်

                            </div>
                        @else
                            <div class="profit-badge negative">

                                <i class="bi bi-arrow-down"></i>

                                အရှုံးဖြစ်နေသည်

                            </div>
                        @endif

                    </div>

                </div>

            </div>



            <!-- =====================================================
                                         CROP BY CROP
                                    ====================================================== -->

            <div class="farmer-section-card">

                <div class="section-title">

                    <div>

                        <h5 class=" text-white">
                            🌾 စိုက်ခင်းတစ်ခင်းချင်းစီ၏ အခြေအနေ
                        </h5>

                        <p>
                            ကုန်ကျစရိတ်၊ ဝင်ငွေနှင့် အမြတ်ကို
                            စိုက်ခင်းအလိုက်ကြည့်ရှုနိုင်ပါသည်။
                        </p>

                    </div>

                    <div class="section-title-icon green">

                        <i class="bi bi-flower1"></i>

                    </div>

                </div>


                <div class="row g-4 mt-1">


                    @forelse ($cropDashboard as $crop)
                        <div class="col-md-6 col-xl-4">

                            <div class="crop-profit-card">


                                <div class="crop-card-top">

                                    <div class="crop-icon">

                                        <i class="bi bi-flower2"></i>

                                    </div>

                                    <span class="crop-status-badge">

                                        @switch($crop->status)
                                            @case('PLANTED')
                                                စိုက်ပျိုးထားသည်
                                            @break

                                            @case('GROWING')
                                                ကြီးထွားနေသည်
                                            @break

                                            @case('READY_TO_SELL')
                                                ရောင်းရန်အဆင်သင့်
                                            @break

                                            @case('HARVESTED')
                                                ရိတ်သိမ်းပြီး
                                            @break

                                            @case('SOLD')
                                                ရောင်းပြီး
                                            @break

                                            @default
                                                {{ $crop->status }}
                                        @endswitch

                                    </span>

                                </div>


                                <h4>
                                    {{ $crop->crop_name }}
                                </h4>


                                <div class="crop-info">

                                    <div>

                                        <span>
                                            စိုက်ပျိုးသည့်နေ့
                                        </span>

                                        <strong>
                                            {{ $crop->planting_date }}
                                        </strong>

                                    </div>

                                    <div>

                                        <span>
                                            ခန့်မှန်းရိတ်သိမ်းနေ့
                                        </span>

                                        <strong>
                                            {{ $crop->estimated_harvest_date }}
                                        </strong>

                                    </div>

                                </div>


                                <div class="crop-money">


                                    <div class="money expense-money">

                                        <span>
                                            ကုန်ကျစရိတ်
                                        </span>

                                        <strong>
                                            {{ $crop->total_expenseMM }}
                                            <small>ကျပ်</small>
                                        </strong>

                                    </div>


                                    <div class="money income-money">

                                        <span>
                                            ဝင်ငွေ
                                        </span>

                                        <strong>
                                            {{ $crop->total_incomeMM }}
                                            <small>ကျပ်</small>
                                        </strong>

                                    </div>

                                </div>


                                <div class="crop-profit">

                                    <span>
                                        အမြတ် / အရှုံး
                                    </span>

                                    <strong class="{{ $crop->profit >= 0 ? 'profit-positive' : 'profit-negative' }}">

                                        {{ $crop->profitMM }}

                                        <small>ကျပ်</small>

                                    </strong>

                                </div>


                            </div>

                        </div>

                        @empty

                            <div class="col-12">

                                <div class="empty-crop">

                                    <i class="bi bi-flower1"></i>

                                    <h5>
                                        စိုက်ခင်းအချက်အလက် မရှိသေးပါ
                                    </h5>

                                    <p>
                                        ပထမဆုံး စိုက်ခင်းတစ်ခု ထည့်သွင်းပါ။
                                    </p>

                                </div>

                            </div>
                        @endforelse


                    </div>

                </div>

            </div>
        </div>
    @endsection
