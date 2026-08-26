@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ပင်မစာမျက်နှာ</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- <div class="row">

            <!-- [ sample-page ] start -->
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Total Page Views</h6>
                        <h4 class="mb-3">4,42,236 <span class="badge bg-light-primary border border-primary"><i
                                    class="ti ti-trending-up"></i> 59.3%</span></h4>
                        <p class="mb-0 text-muted text-sm">You made an extra <span class="text-primary">35,000</span> this
                            year
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Total Users</h6>
                        <h4 class="mb-3">78,250 <span class="badge bg-light-success border border-success"><i
                                    class="ti ti-trending-up"></i> 70.5%</span></h4>
                        <p class="mb-0 text-muted text-sm">You made an extra <span class="text-success">8,900</span> this
                            year</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Total Order</h6>
                        <h4 class="mb-3">18,800 <span class="badge bg-light-warning border border-warning"><i
                                    class="ti ti-trending-down"></i> 27.4%</span></h4>
                        <p class="mb-0 text-muted text-sm">You made an extra <span class="text-warning">1,943</span> this
                            year</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-xl-3">
                <div class="card">
                    <div class="card-body">
                        <h6 class="mb-2 f-w-400 text-muted">Total Sales</h6>
                        <h4 class="mb-3">$35,078 <span class="badge bg-light-danger border border-danger"><i
                                    class="ti ti-trending-down"></i> 27.4%</span></h4>
                        <p class="mb-0 text-muted text-sm">You made an extra <span class="text-danger">$20,395</span> this
                            year
                        </p>
                    </div>
                </div>
            </div>

        </div> --}}

        <div class="admin-dashboard">

            <!-- ==================================================
                                 TOP OVERVIEW
                            ================================================== -->

            <div class="row g-4 dashboard-overview">

                <!-- ==========================================
                             လယ်သမား
                        =========================================== -->

                <div class="col-md-6 col-xl-3">

                    <div class="dashboard-card farmer-card">

                        <div class="dashboard-card-bg"></div>

                        <div class="dashboard-card-top">

                            <div class="dashboard-icon">
                                <i class="ti ti-user-star"></i>
                            </div>

                            <span class="dashboard-mini-label">
                                လယ်သမား
                            </span>

                        </div>

                        <h6>
                            လယ်သမားစုစုပေါင်း
                        </h6>

                        <h2>
                            {{ $totalFarmers }}
                        </h2>

                        <p>
                            စနစ်အတွင်း မှတ်ပုံတင်ထားသော လယ်သမားများ
                        </p>

                    </div>

                </div>


                <!-- ==========================================
                             အဝယ်ဒိုင်
                        =========================================== -->

                <div class="col-md-6 col-xl-3">

                    <div class="dashboard-card station-card">

                        <div class="dashboard-card-bg"></div>

                        <div class="dashboard-card-top">

                            <div class="dashboard-icon">
                                <i class="ti ti-building-store"></i>
                            </div>

                            <span class="dashboard-mini-label">
                                အဝယ်ဒိုင်
                            </span>

                        </div>

                        <h6>
                            အဝယ်ဒိုင်စုစုပေါင်း
                        </h6>

                        <h2>
                            {{ $totalBuyingStations }}
                        </h2>

                        <p>
                            စနစ်အတွင်း ချိတ်ဆက်ထားသော အဝယ်ဒိုင်များ
                        </p>

                    </div>

                </div>


                <!-- ==========================================
                             ကုမ္ပဏီ
                        =========================================== -->

                <div class="col-md-6 col-xl-3">

                    <div class="dashboard-card buyer-card">

                        <div class="dashboard-card-bg"></div>

                        <div class="dashboard-card-top">

                            <div class="dashboard-icon">
                                <i class="ti ti-building"></i>
                            </div>

                            <span class="dashboard-mini-label">
                                ကုမ္ပဏီ
                            </span>

                        </div>

                        <h6>
                            ကုမ္ပဏီစုစုပေါင်း
                        </h6>

                        <h2>
                            {{ $totalBuyers }}
                        </h2>

                        <p>
                            စနစ်အတွင်း မှတ်ပုံတင်ထားသော ကုမ္ပဏီများ
                        </p>

                    </div>

                </div>


                <!-- ==========================================
                             ယာဉ်မောင်း
                        =========================================== -->

                <div class="col-md-6 col-xl-3">

                    <div class="dashboard-card driver-card">

                        <div class="dashboard-card-bg"></div>

                        <div class="dashboard-card-top">

                            <div class="dashboard-icon">
                                <i class="ti ti-steering-wheel"></i>
                            </div>

                            <span class="dashboard-mini-label">
                                ယာဉ်မောင်း
                            </span>

                        </div>

                        <h6>
                            ယာဉ်မောင်းစုစုပေါင်း
                        </h6>

                        <h2>
                            {{ $totalDrivers }}

                        </h2>

                        <p>
                            စနစ်အတွင်း မှတ်ပုံတင်ထားသော ယာဉ်မောင်းများ
                        </p>

                    </div>

                </div>

            </div>



            <!-- ==================================================
                                 FINANCIAL SECTION
                            ================================================== -->

            <div class="row g-4 mt-1">

                <!-- ဝယ်ယူမှုတန်ဖိုး -->

                <div class="col-md-6 col-xl-4">

                    <div class="finance-card purchase-money">

                        <div class="finance-icon">
                            <i class="ti ti-wallet"></i>
                        </div>

                        <div class="finance-content">

                            <span>
                                ဝယ်ယူမှုစုစုပေါင်းတန်ဖိုး
                            </span>

                            <h3>
                                {{ $totalPurchaseAmountMM }}
                                <small>ကျပ်</small>
                            </h3>

                            <p>
                                စုစုပေါင်း {{ $totalPurchases }} ကြိမ်
                            </p>

                        </div>

                    </div>

                </div>


                <!-- ပေးချေပြီးငွေ -->

                <div class="col-md-6 col-xl-4">

                    <div class="finance-card paid-money">

                        <div class="finance-icon">
                            <i class="ti ti-cash"></i>
                        </div>

                        <div class="finance-content">

                            <span>
                                ပေးချေပြီးငွေ
                            </span>

                            <h3>
                                {{ $totalPaidAmountMM }}
                                <small>ကျပ်</small>
                            </h3>

                            <p>
                                လယ်သမားများထံ ပေးချေပြီးငွေ
                            </p>

                        </div>

                    </div>

                </div>


                <!-- ကျန်ငွေ -->

                <div class="col-md-6 col-xl-4">

                    <div class="finance-card remaining-money">

                        <div class="finance-icon">
                            <i class="ti ti-clock-dollar"></i>
                        </div>

                        <div class="finance-content">

                            <span>
                                ကျန်ရှိနေသောငွေ
                            </span>

                            <h3>
                                {{ $remainingPaymentMM }}
                                <small>ကျပ်</small>
                            </h3>

                            <p>
                                လယ်သမားများထံ ပေးချေရန်ကျန်ငွေ
                            </p>

                        </div>

                    </div>

                </div>

            </div>



            <!-- ==================================================
                                 SUPPLY CHAIN
                            ================================================== -->

            <div class="row g-4 mt-1">

                <!-- Warehouse -->

                <div class="col-md-6 col-xl-3">

                    <div class="process-card">

                        <div class="process-icon warehouse">
                            <i class="ti ti-building-warehouse"></i>
                        </div>

                        <div>

                            <span>
                                သိုလှောင်ရုံ
                            </span>

                            <h4>
                                {{ $totalWarehouses }}
                            </h4>

                            <small>
                                စုစုပေါင်း သိုလှောင်ရုံများ
                            </small>

                        </div>

                    </div>

                </div>


                <!-- Batch -->

                <div class="col-md-6 col-xl-3">

                    <div class="process-card">

                        <div class="process-icon batch">
                            <i class="ti ti-package"></i>
                        </div>

                        <div>

                            <span>
                                Batch
                            </span>

                            <h4>
                                {{ $totalBatches }}
                            </h4>

                            <small>
                                စုစုပေါင်း Batch များ
                            </small>

                        </div>

                    </div>

                </div>


                <!-- Shipment -->

                <div class="col-md-6 col-xl-3">

                    <div class="process-card">

                        <div class="process-icon shipment">
                            <i class="ti ti-truck"></i>
                        </div>

                        <div>

                            <span>
                                ပို့ဆောင်မှု
                            </span>

                            <h4>
                                {{ $totalShipments }}

                            </h4>

                            <small>
                                စုစုပေါင်း ပို့ဆောင်မှုများ
                            </small>

                        </div>

                    </div>

                </div>


                <!-- Buyer Order -->

                <div class="col-md-6 col-xl-3">

                    <div class="process-card">

                        <div class="process-icon order">
                            <i class="ti ti-file-invoice"></i>
                        </div>

                        <div>

                            <span>
                                ကုမ္ပဏီအော်ဒါ
                            </span>

                            <h4>
                                {{ $totalBuyerOrders }}
                            </h4>

                            <small>
                                ကုမ္ပဏီများ၏ အော်ဒါများ
                            </small>

                        </div>

                    </div>

                </div>

            </div>



            <!-- ==================================================
                                 REQUEST + PAYMENT STATUS
                            ================================================== -->

            <div class="row g-4 mt-1">

                <!-- Purchase Request -->

                <div class="col-lg-6">

                    <div class="status-panel">

                        <div class="status-panel-header">

                            <div>

                                <h5>
                                    ဝယ်ယူရန်တောင်းဆိုချက်
                                </h5>

                                <span>
                                    Purchase Request Overview
                                </span>

                            </div>

                            <i class="ti ti-clipboard-list"></i>

                        </div>


                        <div class="status-list">

                            <div class="status-row">

                                <div class="status-name">

                                    <span class="status-dot pending"></span>

                                    စောင့်ဆိုင်းနေသည်

                                </div>

                                <strong>
                                    {{ $pendingPurchaseRequests }}
                                </strong>

                            </div>


                            <div class="status-row">

                                <div class="status-name">

                                    <span class="status-dot accepted"></span>

                                    လက်ခံပြီး

                                </div>

                                <strong>
                                    {{ $acceptedPurchaseRequests }}
                                </strong>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- Payment Status -->

                <div class="col-lg-6">

                    <div class="status-panel">

                        <div class="status-panel-header">

                            <div>

                                <h5>
                                    ငွေပေးချေမှုအခြေအနေ
                                </h5>

                                <span>
                                    Farmer Payment Overview
                                </span>

                            </div>

                            <i class="ti ti-cash-banknote"></i>

                        </div>


                        <div class="status-list">

                            <div class="status-row">

                                <div class="status-name">

                                    <span class="status-dot partial"></span>

                                    တစ်စိတ်တစ်ပိုင်းပေးချေပြီး

                                </div>

                                <strong>
                                    {{ $partialPayments }}
                                </strong>

                            </div>


                            <div class="status-row">

                                <div class="status-name">

                                    <span class="status-dot complete"></span>

                                    အပြည့်အဝပေးချေပြီး

                                </div>

                                <strong>
                                    {{ $completePayments }}
                                </strong>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            <!-- ==================================================
                                 BUYER ORDER STATUS
                            ================================================== -->

            <div class="row mt-1">

                <div class="col-12">

                    <div class="order-status-panel">

                        <div class="status-panel-header">

                            <div>

                                <h5>
                                    Buyer Order အခြေအနေ
                                </h5>

                                <span>
                                    လက်ရှိ Order များ၏ အခြေအနေ
                                </span>

                            </div>

                            <i class="ti ti-shopping-bag"></i>

                        </div>


                        <div class="row g-3 mt-1">

                            <div class="col-6 col-md">

                                <div class="order-status-box pending-order">

                                    <span>
                                        စောင့်ဆိုင်းနေသည်
                                    </span>

                                    <strong>
                                        {{ $pendingBuyerOrders }}
                                    </strong>

                                </div>

                            </div>


                            <div class="col-6 col-md">

                                <div class="order-status-box processing-order">

                                    <span>
                                        လုပ်ဆောင်နေသည်
                                    </span>

                                    <strong>
                                        {{ $processingBuyerOrders }}
                                    </strong>

                                </div>

                            </div>


                            <div class="col-6 col-md">

                                <div class="order-status-box partial-order">

                                    <span>
                                        တချို့ပဲရသေးသည်
                                    </span>

                                    <strong>
                                        {{ $partialBuyerOrders }}
                                    </strong>

                                </div>

                            </div>


                            <div class="col-6 col-md">

                                <div class="order-status-box fulfilled-order">

                                    <span>
                                        အပြည့်ရပြီ
                                    </span>

                                    <strong>
                                        {{ $fulfilledBuyerOrders }}
                                    </strong>

                                </div>

                            </div>


                            <div class="col-6 col-md">

                                <div class="order-status-box cancelled-order">

                                    <span>
                                        ပယ်ဖျက်လိုက်သည်
                                    </span>

                                    <strong>
                                        {{ $cancelledBuyerOrders }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection
