@extends('broker.layout.main')


@section('content')
    {{-- <div class="card gradient-bg-2 p-4 pb-0 rounded-10 border-0 mb-4">
        <div class="row">
            <div class="col-xxl-6 col-xxxl-12">
                <div class="pe-xxl-4">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">
                                            Total Employee
                                        </h3>
                                        <h2 class="fs-26 mb-0 lh-1 fw-medium">
                                            1,705
                                        </h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-3">
                                        <div class="bg-info text-white text-center rounded-circle d-flex justify-content-center align-items-center"
                                            style="width: 65px; height: 65px;">
                                            <i class="material-symbols-outlined fs-30">
                                                diversity_3
                                            </i>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center" style="margin-top: 16px;">
                                    <p class="mb-0 fs-14">
                                        4.75% Increase in last month
                                    </p>
                                    <span
                                        class="d-flex align-content-center gap-1 bg-success bg-opacity-10 border border-success"
                                        style="padding: 3px 5px;">
                                        <i class="material-symbols-outlined fs-14 text-success">
                                            trending_up
                                        </i>
                                        <span class="lh-1 fs-14 text-success">
                                            4.75%
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">
                                            New Employee
                                        </h3>
                                        <h2 class="fs-26 mb-0 lh-1 fw-medium">
                                            35
                                        </h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-3">
                                        <div class="bg-primary-50 text-white text-center rounded-circle d-flex justify-content-center align-items-center"
                                            style="width: 65px; height: 65px;">
                                            <i class="material-symbols-outlined fs-30">
                                                groups
                                            </i>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center" style="margin-top: 16px;">
                                    <p class="mb-0 fs-14">
                                        15.5% Increase in last month
                                    </p>
                                    <span
                                        class="d-flex align-content-center gap-1 bg-success bg-opacity-10 border border-success"
                                        style="padding: 3px 5px;">
                                        <i class="material-symbols-outlined fs-14 text-success">
                                            trending_up
                                        </i>
                                        <span class="lh-1 fs-14 text-success">
                                            15.5%
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">
                                            Departures Employee
                                        </h3>
                                        <h2 class="fs-26 mb-0 lh-1 fw-medium">
                                            5
                                        </h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-3">
                                        <div class="bg-warning text-white text-center rounded-circle d-flex justify-content-center align-items-center"
                                            style="width: 65px; height: 65px;">
                                            <i class="material-symbols-outlined fs-30">
                                                supervisor_account
                                            </i>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center" style="margin-top: 16px;">
                                    <p class="mb-0 fs-14">
                                        5.25% departure in last month
                                    </p>
                                    <span
                                        class="d-flex align-content-center gap-1 bg-danger bg-opacity-10 border border-danger"
                                        style="padding: 3px 5px;">
                                        <i class="material-symbols-outlined fs-14 text-danger">
                                            trending_down
                                        </i>
                                        <span class="lh-1 fs-14 text-danger">
                                            5.25%
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="card bg-white p-20 rounded-10 border border-white mb-4">
                                <div class="d-flex">
                                    <div class="flex-grow-1">
                                        <h3 class="mb-10">
                                            Employee Salary
                                        </h3>
                                        <h2 class="fs-26 mb-0 lh-1 fw-medium">
                                            $3.5M
                                        </h2>
                                    </div>
                                    <div class="flex-shrink-0 ms-3">
                                        <div class="bg-info-40 text-white text-center rounded-circle d-flex justify-content-center align-items-center"
                                            style="width: 65px; height: 65px;">
                                            <i class="material-symbols-outlined fs-30">
                                                account_balance
                                            </i>
                                        </div>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center" style="margin-top: 16px;">
                                    <p class="mb-0 fs-14">
                                        10.15% Increase in last month
                                    </p>
                                    <span
                                        class="d-flex align-content-center gap-1 bg-success bg-opacity-10 border border-success"
                                        style="padding: 3px 5px;">
                                        <i class="material-symbols-outlined fs-14 text-success">
                                            trending_up
                                        </i>
                                        <span class="lh-1 fs-14 text-success">
                                            10.15%
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

    <div class="broker-dashboard">

        <!-- =====================================================
             FINANCIAL OVERVIEW
        ====================================================== -->

        <div class="row g-4 mb-4">


            <!-- ဝင်ငွေ -->

            <div class="col-md-6 col-xl-4">

                <div class="broker-finance-card income-card">

                    <div class="finance-circle">
                        <i class="ti ti-arrow-down-right"></i>
                    </div>

                    <div class="finance-info">

                        <span>
                            ဝင်ငွေစုစုပေါင်း
                        </span>

                        <h2>
                            {{ $totalIncomeMM }}
                            <small>ကျပ်</small>
                        </h2>

                        <p>
                            ကုမ္ပဏီများထံမှ ရရှိထားသောငွေ
                        </p>

                    </div>

                    <div class="finance-decoration"></div>

                </div>

            </div>


            <!-- ထွက်ငွေ -->

            <div class="col-md-6 col-xl-4">

                <div class="broker-finance-card expense-card">

                    <div class="finance-circle">
                        <i class="ti ti-arrow-up-right"></i>
                    </div>

                    <div class="finance-info">

                        <span>
                            ထွက်ငွေစုစုပေါင်း
                        </span>

                        <h2>
                            {{ $totalExpenseMM }}
                            <small>ကျပ်</small>
                        </h2>

                        <p>
                            လယ်သမားများထံ ပေးချေထားသောငွေ
                        </p>

                    </div>

                    <div class="finance-decoration"></div>

                </div>

            </div>


            <!-- အမြတ် -->

            <div class="col-md-6 col-xl-4">

                <div class="broker-finance-card profit-card">

                    <div class="finance-circle">
                        <i class="ti ti-chart-arrows"></i>
                    </div>

                    <div class="finance-info">

                        <span>
                            အမြတ်ငွေ
                        </span>

                        <h2>
                            {{ $profitMM }}
                            <small>ကျပ်</small>
                        </h2>

                        <p>
                            ဝင်ငွေမှ ထွက်ငွေနုတ်ပြီး ကျန်ငွေ
                        </p>

                    </div>

                    <div class="finance-decoration"></div>

                </div>

            </div>

        </div>



        <!-- =====================================================
             BUSINESS OVERVIEW
        ====================================================== -->

        <div class="row g-4 mb-4">


            <!-- Buyer Orders -->

            <div class="col-md-6 col-xl-3">

                <div class="broker-overview-card order-overview">

                    <div class="overview-icon">

                        <i class="ti ti-file-invoice"></i>

                    </div>

                    <div class="overview-content">

                        <span>
                            ကုမ္ပဏီအော်ဒါ
                        </span>

                        <h3>
                            {{ $totalBuyerOrders }}
                        </h3>

                        <small>
                            စုစုပေါင်းအော်ဒါ
                        </small>

                    </div>

                    <i class="ti ti-arrow-up-right overview-arrow"></i>

                </div>

            </div>


            <!-- Purchase -->

            <div class="col-md-6 col-xl-3">

                <div class="broker-overview-card purchase-overview">

                    <div class="overview-icon">

                        <i class="ti ti-shopping-bag"></i>

                    </div>

                    <div class="overview-content">

                        <span>
                            လယ်သမားထံ ဝယ်ယူမှု
                        </span>

                        <h3>
                            {{ $totalPurchases }}
                        </h3>

                        <small>
                            စုစုပေါင်းဝယ်ယူမှု
                        </small>

                    </div>

                    <i class="ti ti-arrow-up-right overview-arrow"></i>

                </div>

            </div>


            <!-- Purchase Request -->

            <div class="col-md-6 col-xl-3">

                <div class="broker-overview-card request-overview">

                    <div class="overview-icon">

                        <i class="ti ti-clipboard-list"></i>

                    </div>

                    <div class="overview-content">

                        <span>
                            ဝယ်ယူရန်တောင်းဆိုချက်
                        </span>

                        <h3>
                            {{ $totalPurchaseRequests }}
                        </h3>

                        <small>
                            စုစုပေါင်းတောင်းဆိုချက်
                        </small>

                    </div>

                    <i class="ti ti-arrow-up-right overview-arrow"></i>

                </div>

            </div>


            <!-- Payment -->

            <div class="col-md-6 col-xl-3">

                <div class="broker-overview-card payment-overview">

                    <div class="overview-icon">

                        <i class="ti ti-credit-card"></i>

                    </div>

                    <div class="overview-content">

                        <span>
                            ငွေပေးချေမှု
                        </span>

                        <h3>
                            {{ $totalPurchase }}
                        </h3>

                        <small>
                            စုစုပေါင်းငွေပေးချေမှု
                        </small>

                    </div>

                    <i class="ti ti-arrow-up-right overview-arrow"></i>

                </div>

            </div>

        </div>



        <!-- =====================================================
             ORDER + PAYMENT STATUS
        ====================================================== -->

        <div class="row g-4">


            <!-- Buyer Order Status -->

            <div class="col-lg-7">

                <div class="broker-status-card">

                    <div class="status-heading">

                        <div>

                            <h5>
                                ကုမ္ပဏီအော်ဒါအခြေအနေ
                            </h5>

                            <p>
                                လက်ရှိ အော်ဒါများ၏ အခြေအနေ
                            </p>

                        </div>

                        <div class="status-heading-icon">

                            <i class="ti ti-chart-bar"></i>

                        </div>

                    </div>


                    <div class="order-status-grid">


                        <!-- Pending -->

                        <div class="order-status pending">

                            <span>
                                စောင့်ဆိုင်းနေသည်
                            </span>

                            <strong>
                                {{ $pendingBuyerOrders }}
                            </strong>

                            <i class="ti ti-clock"></i>

                        </div>


                        <!-- Processing -->

                        <div class="order-status processing">

                            <span>
                                လုပ်ဆောင်နေသည်
                            </span>

                            <strong>
                                {{ $processingBuyerOrders }}
                            </strong>

                            <i class="ti ti-loader"></i>

                        </div>


                        <!-- Partial -->

                        <div class="order-status partial">

                            <span>
                                တချို့ပဲရသေးသည်
                            </span>

                            <strong>
                                {{ $partialBuyerOrders }}
                            </strong>

                            <i class="ti ti-adjustments-horizontal"></i>

                        </div>


                        <!-- Fulfilled -->

                        <div class="order-status fulfilled">

                            <span>
                                အပြည့်ရပြီ
                            </span>

                            <strong>
                                {{ $fulfilledBuyerOrders }}
                            </strong>

                            <i class="ti ti-circle-check"></i>

                        </div>

                    </div>

                </div>

            </div>



            <!-- Payment Status -->

            <div class="col-lg-5">

                <div class="broker-status-card">

                    <div class="status-heading">

                        <div>

                            <h5>
                                လယ်သမားငွေပေးချေမှု
                            </h5>

                            <p>
                                ငွေပေးချေမှုအခြေအနေ
                            </p>

                        </div>

                        <div class="status-heading-icon payment-icon">

                            <i class="ti ti-cash"></i>

                        </div>

                    </div>


                    <div class="payment-status-list">


                        <div class="payment-status-item">

                            <div class="payment-status-left">

                                <span class="payment-dot partial-dot"></span>

                                <span>
                                    တစ်စိတ်တစ်ပိုင်းပေးချေပြီး
                                </span>

                            </div>

                            <strong>
                                {{ $partialPayments }}
                            </strong>

                        </div>


                        <div class="payment-status-item">

                            <div class="payment-status-left">

                                <span class="payment-dot complete-dot"></span>

                                <span>
                                    အပြည့်အဝပေးချေပြီး
                                </span>

                            </div>

                            <strong>
                                {{ $completePayments }}
                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- =====================================================
             PURCHASE REQUEST
        ====================================================== -->

        <div class="row g-4 mt-1">

            <div class="col-12">

                <div class="request-summary-card">

                    <div class="request-title">

                        <div>

                            <h5>
                                ဝယ်ယူရန်တောင်းဆိုချက်
                            </h5>

                            <p>
                                လယ်သမားများထံမှ လက်ခံရရှိထားသော
                                ဝယ်ယူရန်တောင်းဆိုချက်များ
                            </p>

                        </div>

                        <i class="ti ti-clipboard-check"></i>

                    </div>


                    <div class="row g-3">


                        <div class="col-md-4">

                            <div class="request-box total-request">

                                <span>
                                    စုစုပေါင်း
                                </span>

                                <strong>
                                    {{ $totalPurchaseRequests }}
                                </strong>

                            </div>

                        </div>


                        <div class="col-md-4">

                            <div class="request-box pending-request">

                                <span>
                                    စောင့်ဆိုင်းနေသည်
                                </span>

                                <strong>
                                    {{ $pendingPurchaseRequests }}
                                </strong>

                            </div>

                        </div>


                        <div class="col-md-4">

                            <div class="request-box accepted-request">

                                <span>
                                    လက်ခံပြီး
                                </span>

                                <strong>
                                    {{ $acceptedPurchaseRequests }}
                                </strong>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
