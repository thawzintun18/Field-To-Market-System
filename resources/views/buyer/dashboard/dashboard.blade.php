@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title">
                <span class="page-title-icon bg-gradient-primary text-white me-2">
                    <i class="mdi mdi-home"></i>
                </span> Dashboard
            </h3>
            <nav aria-label="breadcrumb">
                <ul class="breadcrumb">
                    <li class="breadcrumb-item active" aria-current="page">
                        <span></span>Overview <i class="mdi mdi-alert-circle-outline icon-sm text-primary align-middle"></i>
                    </li>
                </ul>
            </nav>
        </div>
        {{-- <div class="row">
            <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-danger card-img-holder text-white">
                    <div class="card-body">
                        <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                        <h4 class="font-weight-normal mb-3">Weekly Sales <i
                                class="mdi mdi-chart-line mdi-24px float-end"></i>
                        </h4>
                        <h2 class="mb-5">$ 15,0000</h2>
                        <h6 class="card-text">Increased by 60%</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-info card-img-holder text-white">
                    <div class="card-body">
                        <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                        <h4 class="font-weight-normal mb-3">Weekly Orders <i
                                class="mdi mdi-bookmark-outline mdi-24px float-end"></i>
                        </h4>
                        <h2 class="mb-5">45,6334</h2>
                        <h6 class="card-text">Decreased by 10%</h6>
                    </div>
                </div>
            </div>
            <div class="col-md-4 stretch-card grid-margin">
                <div class="card bg-gradient-success card-img-holder text-white">
                    <div class="card-body">
                        <img src="assets/images/dashboard/circle.svg" class="card-img-absolute" alt="circle-image" />
                        <h4 class="font-weight-normal mb-3">Visitors Online <i
                                class="mdi mdi-diamond mdi-24px float-end"></i>
                        </h4>
                        <h2 class="mb-5">95,5741</h2>
                        <h6 class="card-text">Increased by 5%</h6>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="company-dashboard">

            {{-- =========================================================
        Dashboard Header
    ========================================================== --}}
            <div class="dashboard-header mb-4">

                <div>
                    <span class="dashboard-welcome">
                        Company Dashboard
                    </span>

                    <h2 class="dashboard-title">
                        မင်္ဂလာပါ၊ {{ $buyer->business_name ?? 'Company' }}
                    </h2>

                    <p class="dashboard-subtitle mb-0">
                        သင့်ကုမ္ပဏီ၏ Order, Payment နှင့် Shipment အခြေအနေများကို
                        တစ်နေရာတည်းမှ ကြည့်ရှုနိုင်ပါသည်။
                    </p>
                </div>

                <div class="dashboard-date">
                    <div class="date-icon">
                        <i class="ti ti-calendar"></i>
                    </div>

                    <div>
                        <small>Today</small>
                        <strong>
                            {{ now()->format('d M Y') }}
                        </strong>
                    </div>
                </div>

            </div>


            {{-- =========================================================
        Main Statistics
    ========================================================== --}}
            <div class="row g-4 mb-4">

                {{-- Total Orders --}}
                <div class="col-xl-3 col-md-6">

                    <div class="dashboard-stat-card card-orders">

                        <div class="stat-top">

                            <div class="stat-icon">
                                <i class="ti ti-shopping-cart"></i>
                            </div>

                            {{-- <span class="stat-label">
                                Orders
                            </span> --}}

                        </div>

                        <div class="stat-number counter">
                            {{ $totalOrders }}
                        </div>

                        <div class="stat-footer">

                            <span>
                                <i class="ti ti-package"></i>
                                စုစုပေါင်းအော်ဒါ
                            </span>

                            <span class="stat-arrow">
                                <i class="ti ti-arrow-up-right"></i>
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Pending Orders --}}
                <div class="col-xl-3 col-md-6">

                    <div class="dashboard-stat-card card-pending">

                        <div class="stat-top">

                            <div class="stat-icon">
                                <i class="ti ti-clock"></i>
                            </div>

                            {{-- <span class="stat-label">
                                Pending
                            </span> --}}

                        </div>

                        <div class="stat-number counter">
                            {{ $pendingOrders }}
                        </div>

                        <div class="stat-footer">

                            <span>
                                <i class="ti ti-alert-circle"></i>
                                စောင့်ဆိုင်းနေသောအော်ဒါ
                            </span>

                            <span class="stat-arrow">
                                <i class="ti ti-hourglass"></i>
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Fulfilled Orders --}}
                <div class="col-xl-3 col-md-6">

                    <div class="dashboard-stat-card card-success">

                        <div class="stat-top">

                            <div class="stat-icon">
                                <i class="ti ti-circle-check"></i>
                            </div>

                            {{-- <span class="stat-label">
                                Completed
                            </span> --}}

                        </div>

                        <div class="stat-number counter">
                            {{ $fulfilledOrders }}
                        </div>

                        <div class="stat-footer">

                            <span>
                                <i class="ti ti-check"></i>
                                ပြီးစီးပြီးအော်ဒါ
                            </span>

                            <span class="stat-arrow">
                                <i class="ti ti-circle-check"></i>
                            </span>

                        </div>

                    </div>

                </div>


                {{-- Outstanding --}}
                <div class="col-xl-3 col-md-6">

                    <div class="dashboard-stat-card card-warning">

                        <div class="stat-top">

                            <div class="stat-icon">
                                <i class="ti ti-wallet"></i>
                            </div>

                            {{-- <span class="stat-label">
                                Outstanding
                            </span> --}}

                        </div>

                        <div class="stat-number money">
                            {{ $outstandingAmount }} ကျပ်
                        </div>

                        <div class="stat-footer">

                            <span>
                                <i class="ti ti-currency-kyat"></i>
                                ပေးချေရန်ကျန်ငွေ
                            </span>

                            {{-- <span class="stat-arrow">
                                MMK
                            </span> --}}

                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================================================
        Financial Overview
    ========================================================== --}}
            <div class="row g-4 mb-4">

                {{-- Invoice --}}
                <div class="col-xl-4 col-md-6">

                    <div class="info-card invoice-card">

                        <div class="info-card-icon">
                            <i class="ti ti-file-invoice"></i>
                        </div>

                        <div class="info-content">

                            <span>
                                ငွေတောင်းခံလွှာ စုစုပေါင်း
                            </span>

                            <h3>
                                {{ $totalInvoices }}
                            </h3>

                            {{-- <small>
                                Invoice စုစုပေါင်း
                            </small> --}}

                        </div>

                        <div class="info-decoration">
                            <i class="ti ti-file-invoice"></i>
                        </div>

                    </div>

                </div>


                {{-- Total Amount --}}
                <div class="col-xl-4 col-md-6">

                    <div class="info-card amount-card">

                        <div class="info-card-icon">
                            <i class="ti ti-cash"></i>
                        </div>

                        <div class="info-content">

                            <span>
                                ပေးချေရမည့်ငွေ စုစုပေါင်း
                            </span>

                            <h3>
                                {{ $totalInvoiceAmount }} ကျပ်
                            </h3>

                            {{-- <small>
                                MMK
                            </small> --}}

                        </div>

                        <div class="info-decoration">
                            <i class="ti ti-currency-kyat"></i>
                        </div>

                    </div>

                </div>


                {{-- Paid --}}
                <div class="col-xl-4 col-md-6">

                    <div class="info-card paid-card">

                        <div class="info-card-icon">
                            <i class="ti ti-credit-card"></i>
                        </div>

                        <div class="info-content">

                            <span>
                                ပေးချေပြီးငွေ စုစုပေါင်း
                            </span>

                            <h3>
                                {{ $totalPaidAmount }} ကျပ်
                            </h3>

                            <small>
                                ပေးချေပြီးငွေ
                            </small>

                        </div>

                        <div class="info-decoration">
                            <i class="ti ti-circle-check"></i>
                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================================================
        Shipment Overview
    ========================================================== --}}
            <div class="section-heading">

                <div>
                    <span>Logistics Overview</span>
                    <h4>ပို့ဆောင်ရေး အခြေအနေ</h4>
                </div>

                <div class="heading-icon">
                    <i class="ti ti-truck-delivery"></i>
                </div>

            </div>


            <div class="row g-4 mb-4">

                {{-- Total Shipment --}}
                <div class="col-xl-3 col-md-6">

                    <div class="shipment-card">

                        <div class="shipment-icon shipment-blue">
                            <i class="ti ti-truck"></i>
                        </div>

                        <div>
                            <small>ပို့ဆောင်မှု စုစုပေါင်း</small>
                            {{-- <h3>{{ $totalShipments }}</h3> --}}
                            <h3>totalShipments</h3>
                        </div>

                    </div>

                </div>


                {{-- In Transit --}}
                <div class="col-xl-3 col-md-6">

                    <div class="shipment-card">

                        <div class="shipment-icon shipment-purple">
                            <i class="ti ti-route"></i>
                        </div>

                        <div>
                            <small>ပို့ဆောင်နေဆဲ</small>
                            {{-- <h3>{{ $inTransitShipments }}</h3> --}}
                            <h3>inTransitShipments</h3>
                        </div>

                    </div>

                </div>


                {{-- Delivered --}}
                <div class="col-xl-3 col-md-6">

                    <div class="shipment-card">

                        <div class="shipment-icon shipment-green">
                            <i class="ti ti-package-export"></i>
                        </div>

                        <div>
                            <small>ပို့ဆောင်ပြီးစီးမှု</small>
                            {{-- <h3>{{ $deliveredShipments }}</h3> --}}
                            <h3>deliveredShipments</h3>
                        </div>

                    </div>

                </div>


                {{-- Distance --}}
                <div class="col-xl-3 col-md-6">

                    <div class="shipment-card">

                        <div class="shipment-icon shipment-orange">
                            <i class="ti ti-map-pin"></i>
                        </div>

                        <div>
                            <small>ခရီးအကွာအဝေး စုစုပေါင်း</small>
                            <h3>
                                {{-- {{ number_format($totalDistance, 1) }} --}}
                                totalDistance
                                <small>KM</small>
                            </h3>
                        </div>

                    </div>

                </div>

            </div>


            {{-- =========================================================
        Order Status + Upcoming Delivery
    ========================================================== --}}
            <div class="row g-4 mb-4">

                {{-- Order Status --}}
                <div class="col-xl-7">

                    <div class="modern-panel">

                        <div class="panel-header">

                            <div>
                                <span>Order Management</span>
                                <h4>အော်ဒါအခြေအနေ</h4>
                            </div>

                            <div class="panel-header-icon">
                                <i class="ti ti-chart-donut"></i>
                            </div>

                        </div>


                        <div class="order-status-grid">

                            <div class="order-status-item">

                                <div class="status-dot pending-dot"></div>

                                <div>
                                    <span>စောင့်ဆိုင်းနေသည်</span>
                                    <strong>{{ $pendingOrders }}</strong>
                                </div>

                            </div>


                            <div class="order-status-item">

                                <div class="status-dot processing-dot"></div>

                                <div>
                                    <span>လုပ်ဆောင်နေသည်</span>
                                    <strong>{{ $processingOrders }}</strong>
                                </div>

                            </div>


                            <div class="order-status-item">

                                <div class="status-dot partial-dot"></div>

                                <div>
                                    <span>တစ်စိတ်တစ်ပိုင်း ရရှိထားသည်</span>
                                    <strong>{{ $partialOrders }}</strong>
                                </div>

                            </div>


                            <div class="order-status-item">

                                <div class="status-dot fulfilled-dot"></div>

                                <div>
                                    <span>အပြည့်အဝ ပြီးစီးသည်</span>
                                    <strong>{{ $fulfilledOrders }}</strong>
                                </div>

                            </div>


                            <div class="order-status-item">

                                <div class="status-dot cancelled-dot"></div>

                                <div>
                                    <span>ပယ်ဖျက်ထားသည်</span>
                                    <strong>{{ $cancelledOrders }}</strong>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- Upcoming Delivery --}}
                <div class="col-xl-5">

                    <div class="modern-panel">

                        <div class="panel-header">

                            <div>
                                <span>Delivery Schedule</span>
                                <h4>နီးစပ်သော ပို့ဆောင်ရမည့်ရက်</h4>
                            </div>

                            <div class="panel-header-icon delivery-header-icon">
                                <i class="ti ti-calendar-event"></i>
                            </div>

                        </div>


                        @forelse($upcomingDeliveries as $order)
                            <div class="delivery-item">

                                <div class="delivery-date">

                                    <strong>
                                        {{ $order->needed_by_date_day }}
                                    </strong>

                                    <span>
                                        {{ $order->needed_by_date_month }}
                                    </span>

                                </div>


                                <div class="delivery-content">

                                    <strong>
                                        Order #{{ $order->id }}
                                    </strong>

                                    <span>
                                        {{ $order->quantity_required }}

                                        @switch($order->unit)
                                            @case('basket')
                                                တင်း
                                            @break

                                            @case('viss')
                                                ပိဿာ
                                            @break

                                            @case('kg')
                                                ကီလိုဂရမ်
                                            @break

                                            @case('ton')
                                                တန်
                                            @break

                                            @default
                                                {{ $order->unit }}
                                        @endswitch
                                    </span>

                                </div>


                                <div class="delivery-status">

                                    @if ($order->status == 'pending')
                                        <span class="mini-status pending">
                                            စောင့်ဆိုင်းနေသည်
                                        </span>
                                    @elseif($order->status == 'processing')
                                        <span class="mini-status processing">
                                            လုပ်ဆောင်နေသည်
                                        </span>
                                    @elseif($order->status == 'partial')
                                        <span class="mini-status partial">
                                            တစ်စိတ်တစ်ပိုင်း ရရှိထားသည်
                                        </span>
                                    @endif

                                </div>

                            </div>

                            @empty

                                <div class="empty-state">

                                    <div>
                                        <i class="ti ti-calendar-off"></i>
                                    </div>

                                    <p>
                                        လက်ရှိတွင် နီးစပ်သော Delivery မရှိပါ။
                                    </p>

                                </div>
                            @endforelse

                        </div>

                    </div>

                </div>


                {{-- =========================================================
        Recent Orders
    ========================================================== --}}
                <div class="modern-panel mb-4">

                    <div class="panel-header">

                        <div>
                            <span>Recent Activity</span>
                            <h4>နောက်ဆုံးအော်ဒါများ</h4>
                        </div>

                        <a href="" class="view-all-btn">

                            View All
                            <i class="ti ti-arrow-right"></i>

                        </a>

                    </div>


                    <div class="table-responsive">

                        <table class="table modern-table align-middle">

                            <thead>

                                <tr>

                                    <th>အော်ဒါ</th>

                                    <th>အရေအတွက်</th>

                                    <th>မျှော်မှန်းဈေးနှုန်း</th>

                                    <th>လိုအပ်သည့်ရက်</th>

                                    <th>အခြေအနေ</th>

                                </tr>

                            </thead>

                            <tbody>

                                @forelse($recentOrders as $order)
                                    <tr>

                                        <td>

                                            <div class="order-id">

                                                <div class="order-icon">
                                                    <i class="ti ti-package"></i>
                                                </div>

                                                <strong>
                                                    #{{ $order->id }}
                                                </strong>

                                            </div>

                                        </td>


                                        <td>

                                            <strong>
                                                {{ $order->quantity_required }}
                                            </strong>

                                            <small class="text-muted">

                                                @switch($order->unit)
                                                    @case('basket')
                                                        တင်း
                                                    @break

                                                    @case('viss')
                                                        ပိဿာ
                                                    @break

                                                    @case('kg')
                                                        ကီလိုဂရမ်
                                                    @break

                                                    @case('ton')
                                                        တန်
                                                    @break
                                                @endswitch

                                            </small>

                                        </td>


                                        <td>

                                            {{ $order->expected_price_range }}

                                            ကျပ်

                                        </td>


                                        <td>

                                            @if ($order->needed_by_date)
                                                {{ $order->needed_by_date }}
                                            @else
                                                -
                                            @endif

                                        </td>


                                        <td>

                                            @if ($order->status == 'pending')
                                                <span class="table-status pending">
                                                    စောင့်ဆိုင်းနေသည်
                                                </span>
                                            @elseif($order->status == 'processing')
                                                <span class="table-status processing">
                                                    လုပ်ဆောင်နေသည်
                                                </span>
                                            @elseif($order->status == 'partial')
                                                <span class="table-status partial">
                                                    တစ်စိတ်တစ်ပိုင်း ရရှိထားသည်
                                                </span>
                                            @elseif($order->status == 'fulfilled')
                                                <span class="table-status fulfilled">
                                                    အပြည့်အဝ ပြီးစီးသည်
                                                </span>
                                            @elseif($order->status == 'cancelled')
                                                <span class="table-status cancelled">
                                                    ပယ်ဖျက်ထားသည်
                                                </span>
                                            @else
                                                <span class="table-status">
                                                    {{ $order->status }}
                                                </span>
                                            @endif

                                        </td>

                                    </tr>

                                    @empty

                                        <tr>

                                            <td colspan="6">

                                                <div class="table-empty">

                                                    <i class="ti ti-package-off"></i>

                                                    <span>
                                                        Order မရှိသေးပါ။
                                                    </span>

                                                </div>

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>
            </div>
        @endsection
