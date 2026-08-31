@extends('admin.layout.main')
@section('css')
    <style>
        /* =========================================================
       PAGE
    ========================================================= */

        .shipment-detail-page {

            min-height: 100vh;

            padding: 25px 0 60px;

            background:
                radial-gradient(circle at 5% 10%,
                    rgba(134, 239, 172, .16),
                    transparent 30%),
                radial-gradient(circle at 95% 30%,
                    rgba(187, 247, 208, .22),
                    transparent 28%),
                #f6faf7;
        }


        /* =========================================================
       TOPBAR
    ========================================================= */

        .detail-topbar {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 16px;
        }


        .back-button {

            display: inline-flex;

            align-items: center;

            gap: 8px;

            color: #5f7467;

            text-decoration: none;

            font-size: 12px;

            font-weight: 700;

            transition: .3s ease;
        }


        .back-button:hover {

            color: #15803d;

            transform: translateX(-4px);
        }


        .shipment-reference {

            padding: 7px 13px;

            border-radius: 20px;

            color: #287448;

            background: #e9f8ed;

            font-size: 10px;

            font-weight: 800;
        }


        /* =========================================================
       HERO
    ========================================================= */

        .shipment-hero {

            position: relative;

            overflow: hidden;

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            padding: 28px;

            border-radius: 24px;

            background:
                linear-gradient(120deg,
                    #123d29,
                    #17683d 60%,
                    #198754);

            box-shadow:
                0 18px 45px rgba(23, 104, 61, .20);

            color: white;

            animation: heroEnter .6s ease;
        }


        @keyframes heroEnter {

            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }

        }


        .shipment-hero::after {

            content: '';

            position: absolute;

            width: 230px;

            height: 230px;

            right: -70px;

            top: -100px;

            border-radius: 50%;

            background:
                rgba(255, 255, 255, .06);
        }


        .hero-left {

            position: relative;

            z-index: 1;

            display: flex;

            align-items: center;

            gap: 18px;
        }


        .hero-icon {

            width: 66px;

            height: 66px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 19px;

            color: #dcfce7;

            background:
                rgba(255, 255, 255, .12);

            border:
                1px solid rgba(255, 255, 255, .15);

            font-size: 30px;
        }


        .hero-label {

            margin-bottom: 4px;

            color: #b9e7c9;

            font-size: 10px;

            font-weight: 700;
        }


        .hero-left h2 {

            margin: 0;

            font-size: 25px;

            font-weight: 800;
        }


        .hero-left p {

            margin: 6px 0 0;

            color: #c8e5d1;

            font-size: 11px;
        }


        .hero-left p span {

            padding: 0 5px;

            color: #7bc594;
        }


        /* Status */

        .hero-status {

            position: relative;

            z-index: 2;

            display: flex;

            align-items: center;

            gap: 8px;

            padding: 10px 15px;

            border-radius: 30px;

            background:
                rgba(255, 255, 255, .12);

            border:
                1px solid rgba(255, 255, 255, .18);

            font-size: 10px;

            font-weight: 800;

            backdrop-filter: blur(8px);
        }


        .hero-status span {

            width: 7px;

            height: 7px;

            border-radius: 50%;

            background: currentColor;

            box-shadow:
                0 0 0 5px rgba(255, 255, 255, .08);
        }


        .hero-status.transit {

            color: #d8b4fe;
        }


        .hero-status.delivered {

            color: #bbf7d0;
        }


        .hero-status.pending {

            color: #fde68a;
        }


        .hero-status.rejected {

            color: #fecaca;
        }


        /* =========================================================
       PROGRESS
    ========================================================= */

        .progress-card {

            margin-top: 18px;

            padding: 22px;

            border-radius: 20px;

            background: white;

            border:
                1px solid #e7eee9;

            box-shadow:
                0 8px 30px rgba(35, 75, 50, .06);
        }


        .progress-title h5 {

            margin: 0;

            color: #294536;

            font-size: 15px;

            font-weight: 800;
        }


        .progress-title span {

            display: block;

            margin-top: 4px;

            color: #98a49d;

            font-size: 10px;
        }


        .delivery-timeline {

            display: flex;

            align-items: flex-start;

            margin-top: 25px;
        }


        .timeline-step {

            width: 120px;

            display: flex;

            flex-direction: column;

            align-items: center;

            gap: 8px;

            color: #a6b1aa;

            font-size: 9px;

            font-weight: 700;
        }


        .timeline-dot {

            width: 40px;

            height: 40px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            color: #9aa69f;

            background: #f0f4f1;

            border: 4px solid white;

            box-shadow:
                0 0 0 1px #e2e9e4;

            transition: .3s ease;
        }


        .timeline-step.active {

            color: #198754;
        }


        .timeline-step.active .timeline-dot {

            color: white;

            background: #198754;

            box-shadow:
                0 0 0 5px rgba(25, 135, 84, .10);
        }


        .timeline-line {

            flex: 1;

            height: 2px;

            margin-top: 20px;

            background: #e6ece8;
        }


        /* =========================================================
       SUMMARY
    ========================================================= */

        .summary-grid {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 15px;

            margin-top: 18px;
        }


        .summary-item {

            display: flex;

            align-items: center;

            gap: 13px;

            padding: 18px;

            border-radius: 18px;

            background: white;

            border:
                1px solid #e8eee9;

            box-shadow:
                0 7px 24px rgba(35, 75, 50, .05);

            transition: .3s ease;
        }


        .summary-item:hover {

            transform: translateY(-5px);

            box-shadow:
                0 14px 30px rgba(35, 75, 50, .09);
        }


        .summary-icon {

            width: 43px;

            height: 43px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 13px;

            font-size: 19px;
        }


        .summary-icon.quantity {

            color: #166534;

            background: #dcfce7;
        }


        .summary-icon.distance {

            color: #0369a1;

            background: #e0f2fe;
        }


        .summary-icon.fee {

            color: #a16207;

            background: #fef3c7;
        }


        .summary-icon.crop {

            color: #7c3aed;

            background: #ede9fe;
        }


        .summary-item span {

            display: block;

            margin-bottom: 3px;

            color: #929f97;

            font-size: 9px;
        }


        .summary-item strong {

            color: #294536;

            font-size: 13px;

            font-weight: 800;
        }


        /* =========================================================
       MAIN GRID
    ========================================================= */

        .main-grid {

            display: grid;

            grid-template-columns:
                minmax(0, 1.35fr) minmax(320px, .75fr);

            gap: 18px;

            margin-top: 18px;
        }


        .left-column,
        .right-column {

            display: flex;

            flex-direction: column;

            gap: 18px;
        }


        /* =========================================================
       CARDS
    ========================================================= */

        .info-card,
        .history-card,
        .map-card {

            border-radius: 20px;

            background: white;

            border:
                1px solid #e7eee9;

            box-shadow:
                0 8px 28px rgba(35, 75, 50, .055);

            overflow: hidden;
        }


        .card-heading {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 19px 20px;

            border-bottom:
                1px solid #edf2ee;
        }


        .heading-icon {

            width: 40px;

            height: 40px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 12px;

            font-size: 18px;
        }


        .buyer-icon {

            color: #166534;

            background: #dcfce7;
        }


        .driver-icon {

            color: #0369a1;

            background: #e0f2fe;
        }


        .item-icon {

            color: #7c3aed;

            background: #ede9fe;
        }


        .route-icon {

            color: #0f766e;

            background: #ccfbf1;
        }


        .reject-icon {

            color: #b42318;

            background: #fee4e2;
        }


        .card-heading h4 {

            margin: 0;

            color: #294536;

            font-size: 14px;

            font-weight: 800;
        }


        .card-heading span {

            display: block;

            margin-top: 3px;

            color: #a0aaa4;

            font-size: 9px;
        }


        /* =========================================================
       INFO
    ========================================================= */

        .info-content {

            padding: 5px 20px 12px;
        }


        .info-row {

            display: flex;

            align-items: center;

            justify-content: space-between;

            gap: 20px;

            padding: 13px 0;

            border-bottom:
                1px dashed #e9efeb;
        }


        .info-row:last-child {

            border-bottom: none;
        }


        .info-row span {

            color: #8b9991;

            font-size: 10px;
        }


        .info-row strong {

            max-width: 60%;

            text-align: right;

            color: #344b3d;

            font-size: 11px;
        }


        /* =========================================================
       DRIVER
    ========================================================= */

        .driver-profile {

            display: flex;

            align-items: center;

            gap: 12px;

            padding: 20px;
        }


        .driver-big-avatar {

            width: 52px;

            height: 52px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 16px;

            color: #0369a1;

            background: #e0f2fe;

            font-size: 23px;
        }


        .driver-profile h5 {

            margin: 0;

            color: #2d4839;

            font-size: 14px;

            font-weight: 800;
        }


        .driver-profile p {

            margin: 4px 0 0;

            color: #89978f;

            font-size: 10px;
        }


        .vehicle-box {

            margin: 0 20px 20px;

            padding: 15px;

            border-radius: 14px;

            background: #f6faf7;
        }


        .vehicle-title {

            display: flex;

            align-items: center;

            gap: 6px;

            margin-bottom: 14px;

            color: #39714e;

            font-size: 10px;

            font-weight: 800;
        }


        .vehicle-grid {

            display: grid;

            grid-template-columns:
                repeat(2, 1fr);

            gap: 13px;
        }


        .vehicle-grid span {

            display: block;

            margin-bottom: 4px;

            color: #9aa69f;

            font-size: 8px;
        }


        .vehicle-grid strong {

            color: #3c5447;

            font-size: 10px;
        }


        /* =========================================================
       NOT ASSIGNED
    ========================================================= */

        .not-assigned {

            padding: 35px 20px;

            text-align: center;
        }


        .not-assigned i {

            font-size: 30px;

            color: #a4afa8;
        }


        .not-assigned h5 {

            margin: 10px 0 5px;

            color: #596a60;

            font-size: 12px;
        }


        .not-assigned p {

            margin: 0;

            color: #a0aaa4;

            font-size: 9px;
        }


        /* =========================================================
       ITEMS TABLE
    ========================================================= */

        .items-table-wrap {

            overflow-x: auto;
        }


        .items-table {

            width: 100%;

            border-collapse: collapse;
        }


        .items-table th {

            padding: 12px 18px;

            text-align: left;

            color: #8b9991;

            background: #f7faf8;

            font-size: 9px;

            font-weight: 800;

            white-space: nowrap;
        }


        .items-table td {

            padding: 13px 18px;

            border-bottom:
                1px solid #edf2ee;

            color: #58695f;

            font-size: 10px;

            white-space: nowrap;
        }


        .items-table tbody tr {

            transition: .25s ease;
        }


        .items-table tbody tr:hover {

            background: #f5faf6;
        }


        .batch-code {

            padding: 5px 8px;

            border-radius: 7px;

            color: #166534;

            background: #eaf8ee;

            font-size: 9px;

            font-weight: 800;
        }


        .warehouse-name {

            display: flex;

            align-items: center;

            gap: 5px;
        }


        .warehouse-name i {

            color: #198754;
        }


        .no-items {

            padding: 35px !important;

            text-align: center;

            color: #9aa69f !important;
        }


        .no-items i {

            display: block;

            margin-bottom: 5px;

            font-size: 22px;
        }


        /* =========================================================
       MAP
    ========================================================= */

        .map-header {

            display: flex;

            align-items: center;

            justify-content: space-between;

            padding: 18px 20px;
        }


        .map-header h4 {

            margin: 0;

            color: #294536;

            font-size: 14px;

            font-weight: 800;
        }


        .map-header span {

            display: block;

            margin-top: 3px;

            color: #9aa69f;

            font-size: 9px;
        }


        .location-icon {

            width: 38px;

            height: 38px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 12px;

            color: #b42318;

            background: #fee4e2;

        }


        #shipmentMap {

            width: 100%;

            height: 290px;

            z-index: 1;
        }


        .location-info {

            padding: 14px 20px;
        }


        .location-row {

            display: flex;

            align-items: flex-start;

            gap: 9px;

            padding: 10px 0;

            border-bottom:
                1px dashed #e8eee9;
        }


        .location-row:last-child {

            border-bottom: none;
        }


        .location-row>i {

            margin-top: 2px;

            color: #198754;

            font-size: 15px;
        }


        .location-row span {

            display: block;

            color: #99a59e;

            font-size: 8px;
        }


        .location-row strong {

            display: block;

            margin-top: 3px;

            color: #45594c;

            font-size: 10px;

            line-height: 1.5;
        }


        /* =========================================================
       ROUTE
    ========================================================= */

        .route-box {

            padding: 18px 20px 10px;
        }


        .route-point {

            display: flex;

            align-items: flex-start;

            gap: 11px;
        }


        .point-dot {

            width: 12px;

            height: 12px;

            flex-shrink: 0;

            margin-top: 3px;

            border-radius: 50%;
        }


        .point-dot.from {

            background: #0ea5e9;

            box-shadow:
                0 0 0 5px #e0f2fe;
        }


        .point-dot.to {

            background: #ef4444;

            box-shadow:
                0 0 0 5px #fee2e2;
        }


        .route-point span {

            display: block;

            color: #98a49d;

            font-size: 8px;
        }


        .route-point strong {

            display: block;

            margin-top: 4px;

            color: #43574a;

            font-size: 10px;

            line-height: 1.5;
        }


        .route-line {

            width: 2px;

            height: 30px;

            margin: 3px 0 3px 5px;

            border-left:
                2px dashed #c9d6cd;
        }


        .delivery-details {

            display: grid;

            grid-template-columns:
                1fr 1fr;

            margin: 5px 20px 20px;

            padding-top: 15px;

            border-top:
                1px solid #edf2ee;

            gap: 15px;
        }


        .delivery-details span {

            display: block;

            color: #9aa69f;

            font-size: 8px;
        }


        .delivery-details strong {

            display: block;

            margin-top: 4px;

            color: #45594c;

            font-size: 10px;
        }


        .delivery-details .paid {

            color: #15803d;
        }


        .delivery-details .unpaid {

            color: #b45309;
        }


        /* =========================================================
       HISTORY
    ========================================================= */

        .history-list {

            padding: 15px 20px 20px;
        }


        .history-item {

            position: relative;

            display: flex;

            gap: 11px;

            padding-bottom: 18px;
        }


        .history-item:last-child {

            padding-bottom: 0;
        }


        .history-marker {

            width: 30px;

            height: 30px;

            flex-shrink: 0;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            color: #b42318;

            background: #fee4e2;

            font-size: 13px;
        }


        .history-content {

            flex: 1;

            padding-top: 2px;
        }


        .history-head {

            display: flex;

            justify-content: space-between;

            gap: 10px;
        }


        .history-head strong {

            color: #47594d;

            font-size: 10px;
        }


        .history-head small {

            color: #9ba69f;

            font-size: 8px;
        }


        .history-content p {

            margin: 6px 0;

            color: #69786f;

            font-size: 9px;

            line-height: 1.5;
        }


        .history-date {

            color: #a0aaa4;

            font-size: 8px;
        }


        .no-history {

            padding: 30px 20px;

            text-align: center;
        }


        .no-history i {

            color: #16a34a;

            font-size: 28px;
        }


        .no-history p {

            margin: 8px 0 0;

            color: #98a49d;

            font-size: 9px;
        }


        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 1100px) {

            .summary-grid {

                grid-template-columns:
                    repeat(2, 1fr);

            }


            .main-grid {

                grid-template-columns: 1fr;

            }

        }


        @media (max-width: 700px) {

            .shipment-hero {

                align-items: flex-start;

                flex-direction: column;

            }


            .hero-status {

                align-self: flex-start;

            }


            .summary-grid {

                grid-template-columns: 1fr;

            }


            .delivery-timeline {

                overflow-x: auto;

                padding-bottom: 8px;

            }


            .timeline-step {

                min-width: 100px;

            }


            .timeline-line {

                min-width: 35px;

            }


            .vehicle-grid {

                grid-template-columns: 1fr;

            }


            .detail-topbar {

                align-items: flex-start;

                flex-direction: column;

                gap: 10px;

            }

        }


        @media (max-width: 480px) {

            .shipment-hero {

                padding: 20px;

            }


            .hero-icon {

                width: 52px;

                height: 52px;

                font-size: 23px;

            }


            .hero-left h2 {

                font-size: 20px;

            }


            .info-row {

                align-items: flex-start;

                flex-direction: column;

                gap: 5px;

            }


            .info-row strong {

                max-width: 100%;

                text-align: left;

            }

        }
    </style>
@endsection
@section('content')

    <div class="shipment-detail-page">

        <div class="container-fluid px-3 px-lg-4">

            {{-- ================================================= --}}
            {{-- TOP BAR --}}
            {{-- ================================================= --}}

            <div class="detail-topbar">

                <a href="{{ route('admin#brokerShipmentList', [
                    'user_id' => $user_id,
                    'broker_id' => $broker_id,
                ]) }}"
                    class="back-button">

                    <i class="ti ti-arrow-left"></i>

                    <span>Shipment စာရင်းသို့ ပြန်သွားရန်</span>

                </a>


                <div class="top-actions">

                    <span class="shipment-reference">

                        Shipment #

                        {{ $shipment->shipment_id }}

                    </span>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- HERO --}}
            {{-- ================================================= --}}

            <div class="shipment-hero">

                <div class="hero-left">

                    <div class="hero-icon">

                        <i class="ti ti-truck-delivery"></i>

                    </div>

                    <div>

                        <div class="hero-label">
                            ပို့ဆောင်မှု အချက်အလက်
                        </div>

                        <h2>
                            Shipment #{{ $shipment->shipment_id }}
                        </h2>

                        <p>

                            Buyer Order #

                            {{ $shipment->buyer_order_id }}

                            <span>•</span>

                            {{ $shipment->crop_name ?? '-' }}

                        </p>

                    </div>

                </div>


                {{-- Status --}}

                @php

                    $statusClass = match ($shipment->status) {
                        'pending' => 'pending',

                        'shipped' => 'shipped',

                        'inTransit' => 'transit',

                        'delivered' => 'delivered',

                        'rejected' => 'rejected',

                        'cancelled' => 'cancelled',

                        default => 'default',
                    };

                    $statusText = match ($shipment->status) {
                        'pending' => 'စောင့်ဆိုင်းနေသည်',

                        'shipped' => 'ထွက်ခွာပြီး',

                        'inTransit' => 'လမ်းပေါ်တွင်',

                        'delivered' => 'ပို့ဆောင်ပြီး',

                        'rejected' => 'ပယ်ချထားသည်',

                        'cancelled' => 'ပယ်ဖျက်ထားသည်',

                        default => 'မသိရှိရသေး',
                    };

                @endphp


                <div class="hero-status {{ $statusClass }}">

                    <span></span>

                    {{ $statusText }}

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- DELIVERY PROGRESS --}}
            {{-- ================================================= --}}

            <div class="progress-card">

                <div class="progress-title">

                    <div>

                        <h5>
                            ပို့ဆောင်မှု အခြေအနေ
                        </h5>

                        <span>
                            Shipment ၏ လက်ရှိအခြေအနေ
                        </span>

                    </div>

                </div>


                <div class="delivery-timeline">

                    {{-- Pending --}}
                    <div
                        class="
                    timeline-step
                    {{ in_array($shipment->status, ['pending', 'shipped', 'inTransit', 'delivered']) ? 'active' : '' }}
                ">

                        <div class="timeline-dot">

                            <i class="ti ti-clipboard"></i>

                        </div>

                        <span>
                            အော်ဒါလက်ခံ
                        </span>

                    </div>


                    <div class="timeline-line"></div>


                    {{-- Shipped --}}
                    <div
                        class="
                    timeline-step
                    {{ in_array($shipment->status, ['shipped', 'inTransit', 'delivered']) ? 'active' : '' }}
                ">

                        <div class="timeline-dot">

                            <i class="ti ti-truck"></i>

                        </div>

                        <span>
                            ထွက်ခွာ
                        </span>

                    </div>


                    <div class="timeline-line"></div>


                    {{-- Transit --}}
                    <div
                        class="
                    timeline-step
                    {{ in_array($shipment->status, ['inTransit', 'delivered']) ? 'active' : '' }}
                ">

                        <div class="timeline-dot">

                            <i class="ti ti-route"></i>

                        </div>

                        <span>
                            လမ်းပေါ်
                        </span>

                    </div>


                    <div class="timeline-line"></div>


                    {{-- Delivered --}}
                    <div
                        class="
                    timeline-step
                    {{ $shipment->status === 'delivered' ? 'active' : '' }}
                ">

                        <div class="timeline-dot">

                            <i class="ti ti-circle-check"></i>

                        </div>

                        <span>
                            ပို့ဆောင်ပြီး
                        </span>

                    </div>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- SUMMARY CARDS --}}
            {{-- ================================================= --}}

            <div class="summary-grid">

                <div class="summary-item">

                    <div class="summary-icon quantity">
                        <i class="ti ti-package"></i>
                    </div>

                    <div>

                        <span>ပို့ဆောင်သည့်ပမာဏ</span>

                        <strong>
                            {{ enToMmNumber(number_format($shipment->quantity_shipped ?? 0, 0)) }}
                            {{-- {{ $shipment->unit ?? '' }} --}}
                            @if ($shipment->unit == 'basket')
                                တင်း
                            @elseif ($shipment->unit == 'viss')
                                ပိဿာ
                            @elseif ($shipment->unit == 'kg')
                                ကီလိုဂရမ်
                            @elseif ($shipment->unit == 'ton')
                                တန်
                            @endif
                        </strong>

                    </div>

                </div>


                <div class="summary-item">

                    <div class="summary-icon distance">
                        <i class="ti ti-road"></i>
                    </div>

                    <div>

                        <span>ခရီးအကွာအဝေး</span>

                        <strong>
                            {{ enToMmNumber(number_format($shipment->distance_km, 2)) }} ကီလိုမီတာ
                        </strong>

                    </div>

                </div>


                <div class="summary-item">

                    <div class="summary-icon fee">
                        <i class="ti ti-wallet"></i>
                    </div>

                    <div>

                        <span>ပို့ဆောင်ခ</span>

                        <strong>
                            {{ enToMmNumber(number_format($shipment->delivery_fee)) }} ကျပ်
                        </strong>

                    </div>

                </div>


                <div class="summary-item">

                    <div class="summary-icon crop">
                        <i class="ti ti-plant-2"></i>
                    </div>

                    <div>

                        <span>သီးနှံ</span>

                        <strong>
                            {{ $shipment->crop_name ?? '-' }}
                        </strong>

                    </div>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- MAIN GRID --}}
            {{-- ================================================= --}}

            <div class="main-grid">


                {{-- ================================================= --}}
                {{-- LEFT COLUMN --}}
                {{-- ================================================= --}}

                <div class="left-column">


                    {{-- Buyer --}}
                    <div class="info-card">

                        <div class="card-heading">

                            <div class="heading-icon buyer-icon">

                                <i class="ti ti-building-store"></i>

                            </div>

                            <div>

                                <h4>
                                    ဝယ်ယူသူအချက်အလက်
                                </h4>

                                <span>
                                    Buyer Information
                                </span>

                            </div>

                        </div>


                        <div class="info-content">

                            <div class="info-row">

                                <span>
                                    လုပ်ငန်းအမည်
                                </span>

                                <strong>
                                    {{ $shipment->business_name ?? '-' }}
                                </strong>

                            </div>


                            <div class="info-row">

                                <span>
                                    လိုင်စင်အမှတ်
                                </span>

                                <strong>
                                    {{ $shipment->license_no ?? '-' }}
                                </strong>

                            </div>


                            <div class="info-row">

                                <span>
                                    ဖုန်းနံပါတ်
                                </span>

                                <strong>
                                    {{ $shipment->buyer_phone ?? '-' }}
                                </strong>

                            </div>


                            <div class="info-row">

                                <span>
                                    မှာယူထားသည့်ပမာဏ
                                </span>

                                <strong>

                                    {{ enToMmNumber(number_format($shipment->quantity_shipped ?? 0, 0)) }}
                                    {{-- {{ $shipment->unit ?? '' }} --}}
                                    @if ($shipment->unit == 'basket')
                                        တင်း
                                    @elseif ($shipment->unit == 'viss')
                                        ပိဿာ
                                    @elseif ($shipment->unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($shipment->unit == 'ton')
                                        တန်
                                    @endif

                                </strong>

                            </div>


                            <div class="info-row">

                                <span>
                                    အရည်အသွေးလိုအပ်ချက်
                                </span>

                                <strong>
                                    {{ $shipment->quality_requirement ?? '-' }}
                                </strong>

                            </div>

                        </div>

                    </div>


                    {{-- Driver --}}
                    <div class="info-card">

                        <div class="card-heading">

                            <div class="heading-icon driver-icon">

                                <i class="ti ti-steering-wheel"></i>

                            </div>

                            <div>

                                <h4>
                                    ယာဉ်မောင်းအချက်အလက်
                                </h4>

                                <span>
                                    Driver Information
                                </span>

                            </div>

                        </div>


                        @if ($shipment->driver_id)
                            <div class="driver-profile">

                                <div class="driver-big-avatar">

                                    <i class="ti ti-user"></i>

                                </div>

                                <div>

                                    <h5>
                                        {{ $shipment->driver_name ?? '-' }}
                                    </h5>

                                    <p>
                                        {{ $shipment->driver_phone ?? '-' }}
                                    </p>

                                </div>

                            </div>


                            <div class="vehicle-box">

                                <div class="vehicle-title">

                                    <i class="ti ti-truck"></i>

                                    ယာဉ်အချက်အလက်

                                </div>


                                <div class="vehicle-grid">

                                    <div>

                                        <span>
                                            ယာဉ်နံပါတ်
                                        </span>

                                        <strong>
                                            {{ $shipment->vehicle_number ?? '-' }}
                                        </strong>

                                    </div>


                                    <div>

                                        <span>
                                            ယာဉ်အမျိုးအစား
                                        </span>

                                        <strong>
                                            {{ $shipment->vehicle_type ?? '-' }}
                                        </strong>

                                    </div>


                                    <div>

                                        <span>
                                            ယာဉ်အမှတ်တံဆိပ်
                                        </span>

                                        <strong>
                                            {{ $shipment->vehicle_brand ?? '-' }}
                                        </strong>

                                    </div>


                                    <div>

                                        <span>
                                            ယာဉ်မော်ဒယ်
                                        </span>

                                        <strong>
                                            {{ $shipment->vehicle_model ?? '-' }}
                                        </strong>

                                    </div>


                                    <div>

                                        <span>
                                            တင်ဆောင်နိုင်သည့်ပမာဏ
                                        </span>

                                        <strong>
                                            {{ $shipment->load_capacity ?? '-' }}
                                        </strong>

                                    </div>


                                    <div>

                                        <span>
                                            ဆီအမျိုးအစား
                                        </span>

                                        <strong>
                                            {{ $shipment->fuel_type ?? '-' }}
                                        </strong>

                                    </div>

                                </div>

                            </div>
                        @else
                            <div class="not-assigned">

                                <i class="ti ti-user-off"></i>

                                <h5>
                                    ယာဉ်မောင်း သတ်မှတ်ထားခြင်းမရှိပါ
                                </h5>

                                <p>
                                    ဒီ Shipment အတွက် Driver မရှိသေးပါ။
                                </p>

                            </div>
                        @endif

                    </div>


                    {{-- Shipment Items --}}
                    <div class="info-card">

                        <div class="card-heading">

                            <div class="heading-icon item-icon">

                                <i class="ti ti-box"></i>

                            </div>

                            <div>

                                <h4>
                                    Shipment ပစ္စည်းအချက်အလက်
                                </h4>

                                <span>
                                    Batch နှင့် Warehouse
                                </span>

                            </div>

                        </div>


                        <div class="items-table-wrap">

                            <table class="items-table">

                                <thead>

                                    <tr>

                                        <th>
                                            #
                                        </th>

                                        <th>
                                            Batch Code
                                        </th>

                                        <th>
                                            Warehouse
                                        </th>

                                        <th>
                                            ပမာဏ
                                        </th>

                                        <th>
                                            ယူနစ်
                                        </th>

                                    </tr>

                                </thead>

                                <tbody>

                                    @forelse($shipmentItems as $index => $item)
                                        <tr>

                                            <td>
                                                {{ $index + 1 }}
                                            </td>

                                            <td>

                                                <span class="batch-code">

                                                    {{ $item->batch_code ?? '-' }}

                                                </span>

                                            </td>

                                            <td>

                                                <div class="warehouse-name">

                                                    <i class="ti ti-building-warehouse"></i>

                                                    {{ $item->warehouse_name ?? '-' }}

                                                </div>

                                            </td>

                                            <td>

                                                <strong>
                                                    {{ enToMmNumber($item->quantity) }}

                                                </strong>

                                            </td>

                                            <td>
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

                                        </tr>

                                    @empty

                                        <tr>

                                            <td colspan="5" class="no-items">

                                                <i class="ti ti-package-off"></i>

                                                Shipment Item မရှိပါ။

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>

                    </div>

                </div>


                {{-- ================================================= --}}
                {{-- RIGHT COLUMN --}}
                {{-- ================================================= --}}

                <div class="right-column">


                    {{-- Delivery Location --}}
                    <div class="map-card">

                        <div class="map-header">

                            <div>

                                <h4>
                                    ပို့ဆောင်ရမည့်နေရာ
                                </h4>

                                <span>
                                    Delivery Location
                                </span>

                            </div>

                            <div class="location-icon">

                                <i class="ti ti-map-pin"></i>

                            </div>

                        </div>


                        <div id="shipmentMap"></div>


                        <div class="location-info">

                            <div class="location-row">

                                <i class="ti ti-map-pin"></i>

                                <div>

                                    <span>
                                        လိပ်စာ
                                    </span>

                                    <strong>
                                        {{ $shipment->delivery_address ?? '-' }}
                                    </strong>

                                </div>

                            </div>


                            <div class="location-row">

                                <i class="ti ti-building"></i>

                                <div>

                                    <span>
                                        မြို့နယ်
                                    </span>

                                    <strong>
                                        {{ $shipment->delivery_township ?? '-' }}
                                    </strong>

                                </div>

                            </div>


                            <div class="location-row">

                                <i class="ti ti-map"></i>

                                <div>

                                    <span>
                                        ပြည်နယ် / တိုင်းဒေသကြီး
                                    </span>

                                    <strong>
                                        {{ $shipment->delivery_state_region ?? '-' }}
                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Delivery Information --}}
                    <div class="info-card">

                        <div class="card-heading">

                            <div class="heading-icon route-icon">

                                <i class="ti ti-route"></i>

                            </div>

                            <div>

                                <h4>
                                    ပို့ဆောင်မှု အချက်အလက်
                                </h4>

                                <span>
                                    Delivery Information
                                </span>

                            </div>

                        </div>


                        <div class="route-box">

                            <div class="route-point">

                                <div class="point-dot from"></div>

                                <div>

                                    <span>
                                        ထွက်ခွာရာနေရာ
                                    </span>

                                    <strong>
                                        {{ $shipment->from_location ?? '-' }}
                                    </strong>

                                </div>

                            </div>


                            <div class="route-line"></div>


                            <div class="route-point">

                                <div class="point-dot to"></div>

                                <div>

                                    <span>
                                        ပို့ဆောင်မည့်နေရာ
                                    </span>

                                    <strong>
                                        {{ $shipment->to_location ?? '-' }}
                                    </strong>

                                </div>

                            </div>

                        </div>


                        <div class="delivery-details">

                            <div>

                                <span>
                                    လိုအပ်သည့်ရက်
                                </span>

                                <strong>
                                    {{ $shipment->needed_by_date ?? '-' }}
                                </strong>

                            </div>


                            <div>

                                <span>
                                    ပို့ဆောင်ခအခြေအနေ
                                </span>

                                @if ($shipment->delivery_fee_status === 'paid')
                                    <strong class="paid">
                                        ပေးပြီး
                                    </strong>
                                @else
                                    <strong class="unpaid">
                                        မပေးရသေး
                                    </strong>
                                @endif

                            </div>

                        </div>

                    </div>


                    {{-- Rejection History --}}
                    <div class="history-card">

                        <div class="card-heading">

                            <div class="heading-icon reject-icon">

                                <i class="ti ti-history"></i>

                            </div>

                            <div>

                                <h4>
                                    ပယ်ချမှုမှတ်တမ်း
                                </h4>

                                <span>
                                    Rejection History
                                </span>

                            </div>

                        </div>


                        @if ($rejectionHistories->count())
                            <div class="history-list">

                                @foreach ($rejectionHistories as $history)
                                    <div class="history-item">

                                        <div class="history-marker">

                                            <i class="ti ti-x"></i>

                                        </div>

                                        <div class="history-content">

                                            <div class="history-head">

                                                <strong>
                                                    {{ $history->driver_name ?? '-' }}
                                                </strong>

                                                <small>

                                                    {{ $history->vehicle_number ?? '-' }}

                                                </small>

                                            </div>

                                            <p>
                                                {{ $history->reason ?? 'အကြောင်းပြချက်မရှိပါ' }}
                                            </p>

                                            <span class="history-date">

                                                {{ \Carbon\Carbon::parse($history->created_at)->format('d-m-Y H:i') }}

                                            </span>

                                        </div>

                                    </div>
                                @endforeach

                            </div>
                        @else
                            <div class="no-history">

                                <i class="ti ti-circle-check"></i>

                                <p>
                                    ပယ်ချမှုမှတ်တမ်း မရှိပါ။
                                </p>

                            </div>
                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
@section('MapJS')

    <script>
        document.addEventListener(
            'DOMContentLoaded',
            function() {

                let latitude =
                    parseFloat(
                        "{{ $shipment->delivery_latitude ?? 0 }}"
                    );

                let longitude =
                    parseFloat(
                        "{{ $shipment->delivery_longitude ?? 0 }}"
                    );


                /*
                |--------------------------------------------------------------------------
                | Map Location
                |--------------------------------------------------------------------------
                */

                let hasLocation = !isNaN(latitude) &&
                    !isNaN(longitude) &&
                    latitude !== 0 &&
                    longitude !== 0;


                /*
                |--------------------------------------------------------------------------
                | Default Myanmar Location
                |--------------------------------------------------------------------------
                */

                if (!hasLocation) {

                    latitude = 21.9162;

                    longitude = 95.9560;

                }


                /*
                |--------------------------------------------------------------------------
                | Create Map
                |--------------------------------------------------------------------------
                */

                let map =
                    L.map('shipmentMap', {
                        zoomControl: true,
                        scrollWheelZoom: false
                    })
                    .setView(
                        [latitude, longitude],
                        hasLocation ? 15 : 6
                    );


                /*
                |--------------------------------------------------------------------------
                | OpenStreetMap
                |--------------------------------------------------------------------------
                */

                L.tileLayer(
                    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        maxZoom: 19,

                        attribution: '&copy; OpenStreetMap contributors'
                    }
                ).addTo(map);


                /*
                |--------------------------------------------------------------------------
                | Marker
                |--------------------------------------------------------------------------
                */

                if (hasLocation) {

                    let marker =
                        L.marker([
                            latitude,
                            longitude
                        ])
                        .addTo(map);


                    marker.bindPopup(`

                <div style="
                    min-width:170px;
                    font-family:inherit;
                ">

                    <strong>
                        ပို့ဆောင်ရမည့်နေရာ
                    </strong>

                    <br>

                    {{ $shipment->delivery_township ?? '' }}

                    <br>

                    {{ $shipment->delivery_state_region ?? '' }}

                </div>

            `)
                        .openPopup();

                }


                /*
                |--------------------------------------------------------------------------
                | Fix Map Size
                |--------------------------------------------------------------------------
                */

                setTimeout(function() {

                    map.invalidateSize();

                }, 300);

            }
        );
    </script>
@endsection
