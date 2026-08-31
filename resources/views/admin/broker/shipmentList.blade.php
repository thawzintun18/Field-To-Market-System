@extends('admin.layout.main')
@section('css')
    <style>
        /* =========================================
                MAIN BACKGROUND
                ========================================= */

        .shipment-wrapper {

            min-height: 100vh;

            padding: 25px 0 60px;

            background:
                linear-gradient(135deg,
                    #f4faf6 0%,
                    #edf7f0 50%,
                    #f8fbf9 100%);
        }


        /* =========================================
                HEADER
                ========================================= */

        .shipment-top {
            margin-bottom: 25px;
        }

        .back-link {

            display: inline-flex;

            align-items: center;

            gap: 7px;

            color: #587065;

            font-size: 13px;

            font-weight: 600;

            text-decoration: none;

            transition: .3s ease;
        }

        .back-link:hover {

            color: #198754;

            transform: translateX(-5px);
        }


        .heading-area {

            display: flex;

            align-items: center;

            gap: 16px;

            margin-top: 15px;
        }


        .truck-logo {

            width: 62px;

            height: 62px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 20px;

            color: white;

            font-size: 29px;

            background:
                linear-gradient(135deg,
                    #14532d,
                    #16a34a);

            box-shadow:
                0 12px 25px rgba(22, 101, 52, .20);

            animation: truckFloat 3s ease-in-out infinite;
        }


        @keyframes truckFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-5px);
            }

        }


        .heading-area h2 {

            margin: 0;

            color: #19382a;

            font-size: 26px;

            font-weight: 800;
        }


        .heading-area p {

            margin: 5px 0 0;

            color: #7b8c82;

            font-size: 13px;
        }


        /* =========================================
                STATISTICS
                ========================================= */

        .stat-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 16px;

            margin-bottom: 22px;
        }


        .stat-card {

            position: relative;

            overflow: hidden;

            display: flex;

            align-items: center;

            gap: 15px;

            padding: 20px;

            min-height: 125px;

            border-radius: 18px;

            background: white;

            border: 1px solid rgba(31, 84, 52, .08);

            box-shadow:
                0 8px 25px rgba(28, 70, 45, .06);

            transition:
                transform .3s ease,
                box-shadow .3s ease;
        }


        .stat-card::after {

            content: '';

            position: absolute;

            width: 100px;

            height: 100px;

            right: -35px;

            bottom: -45px;

            border-radius: 50%;

            background:
                rgba(22, 163, 74, .06);
        }


        .stat-card:hover {

            transform: translateY(-6px);

            box-shadow:
                0 15px 35px rgba(28, 70, 45, .11);
        }


        .stat-symbol {

            width: 50px;

            height: 50px;

            flex-shrink: 0;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 15px;

            font-size: 23px;
        }


        .total-card .stat-symbol {

            color: #166534;

            background: #dcfce7;
        }


        .pending-card .stat-symbol {

            color: #a16207;

            background: #fef9c3;
        }


        .transit-card .stat-symbol {

            color: #0369a1;

            background: #e0f2fe;
        }


        .delivered-card .stat-symbol {

            color: #047857;

            background: #d1fae5;
        }


        .stat-content span {

            display: block;

            color: #78887e;

            font-size: 11px;

            margin-bottom: 3px;
        }


        .stat-content strong {

            display: block;

            color: #1e3929;

            font-size: 26px;

            font-weight: 800;

            line-height: 1.1;
        }


        .stat-content small {

            display: block;

            margin-top: 5px;

            color: #9aa79f;

            font-size: 10px;
        }


        /* =========================================
                MAIN PANEL
                ========================================= */

        .shipment-panel {

            overflow: hidden;

            border-radius: 22px;

            background: white;

            border: 1px solid rgba(25, 80, 48, .08);

            box-shadow:
                0 12px 35px rgba(30, 70, 45, .07);
        }


        /* =========================================
                PANEL HEADER
                ========================================= */

        .panel-header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            padding: 22px 24px;

            border-bottom: 1px solid #edf2ee;
        }


        .panel-header h4 {

            margin: 0;

            color: #19382a;

            font-size: 18px;

            font-weight: 800;
        }


        .panel-header p {

            margin: 4px 0 0;

            color: #89968e;

            font-size: 11px;
        }


        .panel-actions {

            display: flex;

            align-items: center;

            gap: 10px;
        }


        /* Search */

        .search-box {

            width: 220px;

            height: 40px;

            display: flex;

            align-items: center;

            gap: 8px;

            padding: 0 12px;

            border-radius: 11px;

            background: #f5f9f6;

            border: 1px solid #e4ece6;

            transition: .3s ease;
        }


        .search-box:focus-within {

            background: white;

            border-color: #65a978;

            box-shadow:
                0 0 0 3px rgba(34, 197, 94, .08);
        }


        .search-box i {

            color: #789084;

            font-size: 17px;
        }


        .search-box input {

            width: 100%;

            border: none;

            outline: none;

            background: transparent;

            color: #30463a;

            font-size: 12px;
        }


        .search-box input::placeholder {

            color: #a2ada7;
        }


        /* Filter */

        .status-filter {

            height: 40px;

            min-width: 155px;

            padding: 0 12px;

            border-radius: 11px;

            color: #53655a;

            background: #f5f9f6;

            border: 1px solid #e4ece6;

            outline: none;

            font-size: 12px;

            cursor: pointer;
        }


        .status-filter:focus {

            border-color: #65a978;
        }


        /* =========================================
                TABLE
                ========================================= */

        .shipment-table {

            width: 100%;

            border-collapse: separate;

            border-spacing: 0;
        }


        .shipment-table thead {

            background: #f7faf8;
        }


        .shipment-table th {

            padding: 15px 16px;

            color: #78877e;

            border-bottom: 1px solid #e8eee9;

            font-size: 10px;

            font-weight: 800;

            white-space: nowrap;
        }


        .shipment-table td {

            padding: 15px 16px;

            border-bottom: 1px solid #edf2ee;

            vertical-align: middle;
        }


        .shipment-row {

            transition:
                background .25s ease,
                transform .25s ease;
        }


        .shipment-row:hover {

            background: #f5fbf7;
        }


        .shipment-row:last-child td {

            border-bottom: none;
        }


        /* =========================================
                SHIPMENT CELL
                ========================================= */

        .shipment-number {

            display: flex;

            align-items: center;

            gap: 10px;
        }


        .shipment-icon {

            width: 39px;

            height: 39px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 12px;

            color: #166534;

            background: #eaf8ee;

            font-size: 17px;
        }


        .shipment-number strong {

            display: block;

            color: #244233;

            font-size: 13px;
        }


        .shipment-number small {

            display: block;

            margin-top: 3px;

            color: #98a49d;

            font-size: 9px;
        }


        /* =========================================
                BUYER
                ========================================= */

        .buyer-cell,
        .driver-cell {

            display: flex;

            align-items: center;

            gap: 9px;
        }


        .buyer-avatar,
        .driver-avatar {

            width: 35px;

            height: 35px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            color: #167044;

            background: #e8f7ed;

            font-size: 15px;
        }


        .buyer-cell strong,
        .driver-cell strong {

            display: block;

            max-width: 130px;

            overflow: hidden;

            text-overflow: ellipsis;

            white-space: nowrap;

            color: #344b3d;

            font-size: 11px;
        }


        .buyer-cell small,
        .driver-cell small {

            display: block;

            margin-top: 3px;

            color: #9aa69f;

            font-size: 9px;
        }


        /* =========================================
                CROP
                ========================================= */

        .crop-cell {

            display: flex;

            align-items: center;

            gap: 7px;
        }


        .crop-icon {

            width: 29px;

            height: 29px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 9px;

            color: #15803d;

            background: #dcfce7;
        }


        .crop-cell strong {

            color: #385142;

            font-size: 11px;
        }


        /* =========================================
                DRIVER
                ========================================= */

        .no-driver {

            display: inline-block;

            padding: 6px 9px;

            border-radius: 8px;

            color: #a16207;

            background: #fef9c3;

            font-size: 9px;
        }


        /* =========================================
                QUANTITY
                ========================================= */

        .quantity-cell strong {

            display: block;

            color: #1f4430;

            font-size: 13px;

            font-weight: 800;
        }


        .quantity-cell span {

            color: #98a49d;

            font-size: 9px;
        }


        /* =========================================
                DISTANCE
                ========================================= */

        .distance-cell {

            display: flex;

            align-items: center;

            gap: 5px;
        }


        .distance-cell i {

            color: #16803e;

            font-size: 15px;
        }


        .distance-cell strong {

            color: #385142;

            font-size: 11px;
        }


        .distance-cell span {

            color: #98a49d;

            font-size: 9px;
        }


        /* =========================================
                FEE
                ========================================= */

        .fee-cell strong {

            color: #28513a;

            font-size: 12px;
        }


        .fee-cell span {

            color: #9aa69f;

            font-size: 9px;
        }


        .fee-paid,
        .fee-unpaid {

            display: inline-block;

            margin-top: 4px;

            padding: 3px 7px;

            border-radius: 20px;

            font-size: 8px;

            font-weight: 700;
        }


        .fee-paid {

            color: #087f3b;

            background: #dcfce7;
        }


        .fee-unpaid {

            color: #a16207;

            background: #fef3c7;
        }


        /* =========================================
                STATUS
                ========================================= */

        .shipment-status {

            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 7px 10px;

            border-radius: 20px;

            font-size: 9px;

            font-weight: 700;

            white-space: nowrap;
        }


        .status-light {

            width: 6px;

            height: 6px;

            border-radius: 50%;
        }


        .status-pending {

            color: #a16207;

            background: #fef9c3;
        }


        .status-pending .status-light {

            background: #eab308;
        }


        .status-shipped {

            color: #0369a1;

            background: #e0f2fe;
        }


        .status-shipped .status-light {

            background: #0284c7;
        }


        .status-transit {

            color: #6d28d9;

            background: #ede9fe;
        }


        .status-transit .status-light {

            background: #8b5cf6;
        }


        .status-delivered {

            color: #047857;

            background: #d1fae5;
        }


        .status-delivered .status-light {

            background: #10b981;
        }


        .status-rejected {

            color: #b42318;

            background: #fee4e2;
        }


        .status-rejected .status-light {

            background: #ef4444;
        }


        .status-cancelled {

            color: #64748b;

            background: #f1f5f9;
        }


        .status-cancelled .status-light {

            background: #64748b;
        }


        /* =========================================
                DETAIL BUTTON
                ========================================= */

        .detail-button {

            width: 35px;

            height: 35px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            border-radius: 11px;

            color: #166534;

            background: #edf9f0;

            text-decoration: none;

            transition: all .3s ease;
        }


        .detail-button:hover {

            color: white;

            background: #198754;

            transform:
                translate(2px, -2px) rotate(3deg);

            box-shadow:
                0 8px 18px rgba(25, 135, 84, .20);
        }


        /* =========================================
                EMPTY
                ========================================= */

        .empty-state {

            padding: 65px 20px;

            text-align: center;
        }


        .empty-icon {

            width: 70px;

            height: 70px;

            display: flex;

            align-items: center;

            justify-content: center;

            margin: auto;

            border-radius: 22px;

            color: #759383;

            background: #edf5ef;

            font-size: 31px;

        }


        .empty-state h5 {

            margin: 17px 0 5px;

            color: #405348;

            font-size: 15px;

            font-weight: 800;
        }


        .empty-state p {

            margin: 0;

            color: #9aa69f;

            font-size: 11px;
        }


        .search-empty {

            padding: 50px 20px;

            text-align: center;

            color: #8a9890;
        }


        .search-empty i {

            font-size: 35px;
        }


        .search-empty h5 {

            margin: 10px 0 5px;

            font-size: 14px;

            color: #506158;
        }


        .search-empty p {

            margin: 0;

            font-size: 11px;
        }


        /* =========================================
                RESPONSIVE
                ========================================= */

        @media (max-width: 1200px) {

            .stat-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media (max-width: 768px) {

            .panel-header {

                align-items: stretch;

                flex-direction: column;

            }


            .panel-actions {

                width: 100%;

                flex-direction: column;

            }


            .search-box,
            .status-filter {

                width: 100%;

            }


            .heading-area h2 {

                font-size: 21px;

            }

        }


        @media (max-width: 576px) {

            .stat-grid {

                grid-template-columns: 1fr;

            }


            .heading-area {

                align-items: flex-start;

            }


            .truck-logo {

                width: 50px;

                height: 50px;

                font-size: 22px;

            }

        }
    </style>
@endsection
@section('content')
    <div class="shipment-wrapper">

        <div class="container-fluid px-3 px-lg-4">

            {{-- ================= TOP HEADER ================= --}}
            <div class="shipment-top">

                <div class="top-left">

                    <a href="{{ route('broker#accountList') }}" class="back-link">

                        <i class="ti ti-arrow-left"></i>

                        အ၀ယ်ဒိုင်စာရင်း
                    </a>

                    <div class="heading-area">

                        <div class="truck-logo">
                            <i class="ti ti-truck-delivery"></i>
                        </div>

                        <div>

                            <h2>
                                ပို့ဆောင်မှု စီမံခန့်ခွဲမှု
                            </h2>

                            <p>
                                Broker နှင့်သက်ဆိုင်သော Shipment များ
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ================= STATISTICS ================= --}}
            @php

                $totalShipment = $shipments->count();

                $pendingShipment = $shipments->where('status', 'pending')->count();

                $transitShipment = $shipments->where('status', 'inTransit')->count();

                $deliveredShipment = $shipments->where('status', 'delivered')->count();

                $rejectedShipment = $shipments->where('status', 'rejected')->count();

            @endphp


            <div class="stat-grid">

                {{-- Total --}}
                <div class="stat-card total-card">

                    <div class="stat-symbol">
                        <i class="ti ti-package"></i>
                    </div>

                    <div class="stat-content">

                        <span>စုစုပေါင်း Shipment</span>

                        <strong>
                            {{ $totalShipment }}
                        </strong>

                        <small>
                            ပို့ဆောင်မှုအားလုံး
                        </small>

                    </div>

                </div>


                {{-- Pending --}}
                <div class="stat-card pending-card">

                    <div class="stat-symbol">
                        <i class="ti ti-clock"></i>
                    </div>

                    <div class="stat-content">

                        <span>စောင့်ဆိုင်းနေသည်</span>

                        <strong>
                            {{ $pendingShipment }}
                        </strong>

                        <small>
                            လက်ရှိ Pending
                        </small>

                    </div>

                </div>


                {{-- Transit --}}
                <div class="stat-card transit-card">

                    <div class="stat-symbol">
                        <i class="ti ti-route"></i>
                    </div>

                    <div class="stat-content">

                        <span>လမ်းပေါ်တွင်</span>

                        <strong>
                            {{ $transitShipment }}
                        </strong>

                        <small>
                            ပို့ဆောင်နေဆဲ
                        </small>

                    </div>

                </div>


                {{-- Delivered --}}
                <div class="stat-card delivered-card">

                    <div class="stat-symbol">
                        <i class="ti ti-circle-check"></i>
                    </div>

                    <div class="stat-content">

                        <span>ပို့ဆောင်ပြီး</span>

                        <strong>
                            {{ $deliveredShipment }}
                        </strong>

                        <small>
                            အောင်မြင်စွာပြီးဆုံး
                        </small>

                    </div>

                </div>

            </div>


            {{-- ================= MAIN PANEL ================= --}}
            <div class="shipment-panel">

                {{-- Panel Header --}}
                <div class="panel-header">

                    <div>

                        <h4>
                            Shipment စာရင်း
                        </h4>

                        <p>
                            လက်ရှိ ပို့ဆောင်မှုအခြေအနေများ
                        </p>

                    </div>


                    <div class="panel-actions">

                        {{-- Search --}}
                        <div class="search-box">

                            <i class="ti ti-search"></i>

                            <input type="text" id="shipmentSearch" placeholder="ရှာဖွေရန်...">

                        </div>


                        {{-- Filter --}}
                        <select id="statusFilter" class="status-filter">

                            <option value="all">
                                အခြေအနေအားလုံး
                            </option>

                            <option value="pending">
                                စောင့်ဆိုင်းနေသည်
                            </option>

                            <option value="shipped">
                                ထွက်ခွာပြီး
                            </option>

                            <option value="inTransit">
                                လမ်းပေါ်တွင်
                            </option>

                            <option value="delivered">
                                ပို့ဆောင်ပြီး
                            </option>

                            <option value="rejected">
                                ပယ်ချထားသည်
                            </option>

                            <option value="cancelled">
                                ပယ်ဖျက်ထားသည်
                            </option>

                        </select>

                    </div>

                </div>


                {{-- ================= TABLE ================= --}}
                <div class="table-responsive">

                    <table class="shipment-table">

                        <thead>

                            <tr>

                                <th>
                                    Shipment
                                </th>

                                <th>
                                    ကုမ္ပဏီ
                                </th>

                                <th>
                                    သီးနှံ
                                </th>

                                <th>
                                    ယာဉ်မောင်း
                                </th>

                                <th>
                                    ပမာဏ
                                </th>

                                <th>
                                    အကွာအဝေး
                                </th>

                                <th>
                                    ပို့ဆောင်ခ
                                </th>

                                <th>
                                    အခြေအနေ
                                </th>

                                <th>
                                    အသေးစိတ်
                                </th>

                            </tr>

                        </thead>


                        <tbody id="shipmentTableBody">

                            @forelse($shipments as $shipment)
                                <tr class="shipment-row" data-status="{{ $shipment->status }}">

                                    {{-- Shipment --}}
                                    <td>

                                        <div class="shipment-number">

                                            <div class="shipment-icon">

                                                <i class="ti ti-package-export"></i>

                                            </div>

                                            <div>

                                                <strong>
                                                    #{{ $shipment->shipment_id }}
                                                </strong>

                                                <small>
                                                    အော်ဒါ #{{ $shipment->buyer_order_id }}
                                                </small>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- Buyer --}}
                                    <td>

                                        <div class="buyer-cell">

                                            <div class="buyer-avatar">
                                                <i class="ti ti-building-store"></i>
                                            </div>

                                            <div>

                                                <strong>
                                                    {{ $shipment->business_name ?? '-' }}
                                                </strong>

                                                <small>
                                                    ဝယ်ယူသူ
                                                </small>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- Crop --}}
                                    <td>

                                        <div class="crop-cell">

                                            <span class="crop-icon">
                                                <i class="ti ti-plant-2"></i>
                                            </span>

                                            <strong>
                                                {{ $shipment->crop_name ?? '-' }}
                                            </strong>

                                        </div>

                                    </td>


                                    {{-- Driver --}}
                                    <td>

                                        @if ($shipment->driver_name)
                                            <div class="driver-cell">

                                                <div class="driver-avatar">
                                                    <i class="ti ti-steering-wheel"></i>
                                                </div>

                                                <div>

                                                    <strong>
                                                        {{ $shipment->driver_name }}
                                                    </strong>

                                                    <small>
                                                        {{ $shipment->vehicle_number ?? '-' }}
                                                    </small>

                                                </div>

                                            </div>
                                        @else
                                            <span class="no-driver">
                                                ယာဉ်မောင်း မသတ်မှတ်ရသေးပါ
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Quantity --}}
                                    <td>

                                        <div class="quantity-cell">

                                            <strong>
                                                {{ enToMmNumber(number_format($shipment->quantity_shipped, 0)) ?? '-' }}
                                            </strong>

                                            <span>
                                                @if ($shipments[0]->unit == 'basket')
                                                    တင်း
                                                @elseif ($shipments[0]->unit == 'viss')
                                                    ပိဿာ
                                                @elseif ($shipments[0]->unit == 'kg')
                                                    ကီလိုဂရမ်
                                                @elseif ($shipments[0]->unit == 'ton')
                                                    တန်
                                                @endif
                                            </span>

                                        </div>

                                    </td>


                                    {{-- Distance --}}
                                    <td>

                                        <div class="distance-cell">

                                            <i class="ti ti-route"></i>

                                            <strong>
                                                {{ enToMmNumber(number_format($shipment->distance_km, 2)) ?? '-' }}

                                            </strong>

                                            <span>
                                                ကီလိုမီတာ
                                            </span>

                                        </div>

                                    </td>


                                    {{-- Delivery Fee --}}
                                    <td>

                                        <div class="fee-cell">

                                            <strong>
                                                {{ enToMmNumber(number_format($shipment->delivery_fee)) ?? '-' }}
                                            </strong>

                                            <span>
                                                ကျပ်
                                            </span>

                                        </div>

                                        @if ($shipment->delivery_fee_status == 'paid')
                                            <span class="fee-paid">
                                                ပေးပြီး
                                            </span>
                                        @else
                                            <span class="fee-unpaid">
                                                မပေးရသေး
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @php

                                            $statusClass = match ($shipment->status) {
                                                'pending' => 'status-pending',

                                                'shipped' => 'status-shipped',

                                                'inTransit' => 'status-transit',

                                                'delivered' => 'status-delivered',

                                                'rejected' => 'status-rejected',

                                                'cancelled' => 'status-cancelled',

                                                default => 'status-default',
                                            };

                                            $statusText = match ($shipment->status) {
                                                'pending' => 'စောင့်ဆိုင်းနေသည်',

                                                'shipped' => 'ထွက်ခွာပြီး',

                                                'inTransit' => 'လမ်းပေါ်တွင်',

                                                'delivered' => 'ပို့ဆောင်ပြီး',

                                                'rejected' => 'ပယ်ချထားသည်',

                                                'cancelled' => 'ပယ်ဖျက်ထားသည်',

                                                default => $shipment->status,
                                            };

                                        @endphp


                                        <span class="shipment-status {{ $statusClass }}">

                                            <span class="status-light"></span>

                                            {{ $statusText }}

                                        </span>

                                    </td>


                                    {{-- Detail --}}
                                    <td>

                                        <a href="{{ route('admin#brokerShipmentDetail', [
                                            'user_id' => $user_id,
                                            'broker_id' => $broker_id,
                                            'shipment_id' => $shipment->shipment_id,
                                        ]) }}"
                                            class="detail-button">

                                            <i class="ti ti-arrow-up-right"></i>

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="9">

                                        <div class="empty-state">

                                            <div class="empty-icon">

                                                <i class="ti ti-truck-off"></i>

                                            </div>

                                            <h5>
                                                Shipment မရှိသေးပါ
                                            </h5>

                                            <p>
                                                ဒီ Broker နှင့်သက်ဆိုင်သော
                                                ပို့ဆောင်မှုမှတ်တမ်း မတွေ့ရှိပါ။
                                            </p>

                                        </div>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>


                {{-- Search Not Found --}}
                <div id="noSearchResult" class="search-empty" style="display:none;">

                    <i class="ti ti-search-off"></i>

                    <h5>
                        ရှာဖွေမှုနှင့် ကိုက်ညီသော Shipment မရှိပါ
                    </h5>

                    <p>
                        ရှာဖွေလိုသော အချက်အလက်ကို ပြန်လည်စစ်ဆေးပါ။
                    </p>

                </div>

            </div>

        </div>

    </div>
@endsection
@section('MapJS')
    {{-- ================= JAVASCRIPT ================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const searchInput =
                document.getElementById('shipmentSearch');

            const statusFilter =
                document.getElementById('statusFilter');

            const rows =
                document.querySelectorAll('.shipment-row');

            const noResult =
                document.getElementById('noSearchResult');


            function filterShipments() {

                const searchValue =
                    searchInput.value.toLowerCase().trim();

                const selectedStatus =
                    statusFilter.value;

                let visibleCount = 0;


                rows.forEach(function(row) {

                    const rowText =
                        row.innerText.toLowerCase();

                    const rowStatus =
                        row.dataset.status;


                    const matchesSearch =
                        rowText.includes(searchValue);

                    const matchesStatus =
                        selectedStatus === 'all' ||
                        rowStatus === selectedStatus;


                    if (
                        matchesSearch &&
                        matchesStatus
                    ) {

                        row.style.display = '';

                        visibleCount++;

                    } else {

                        row.style.display = 'none';

                    }

                });


                if (visibleCount === 0) {

                    noResult.style.display = 'block';

                } else {

                    noResult.style.display = 'none';

                }

            }


            searchInput.addEventListener(
                'input',
                filterShipments
            );


            statusFilter.addEventListener(
                'change',
                filterShipments
            );

        });
    </script>
@endsection
