@extends('admin.layout.main')
@section('css')
    <style>
        /* =========================================================
       AGRICULTURE ORDER PAGE
       Green / Nature Theme
       ========================================================= */

        :root {
            --agri-dark: #1B5E20;
            --agri-primary: #2E7D32;
            --agri-green: #388E3C;
            --agri-light: #E8F5E9;
            --agri-soft: #F1F8F2;
            --agri-mint: #EAF7EC;

            --text-dark: #26352A;
            --text-main: #34443A;
            --text-muted: #68776D;
            --text-light: #8A968E;

            --border: #DDE9DF;
            --white: #FFFFFF;

            --warning: #F9A825;
            --warning-bg: #FFF8E1;

            --danger: #D32F2F;
            --danger-bg: #FFEBEE;

            --info: #1976D2;
            --info-bg: #E3F2FD;

            --shadow-sm: 0 5px 18px rgba(46, 125, 50, .07);
            --shadow-md: 0 12px 30px rgba(46, 125, 50, .11);
            --shadow-lg: 0 20px 45px rgba(27, 94, 32, .15);
        }


        /* =========================================================
       ORDER PAGE HEADER
       ========================================================= */

        .order-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;

            padding: 26px 30px;
            min-height: 105px;

            border-radius: 22px;

            background:
                linear-gradient(125deg,
                    #1B5E20 0%,
                    #2E7D32 48%,
                    #43A047 100%);

            color: #fff;

            box-shadow:
                0 15px 35px rgba(27, 94, 32, .22);

            position: relative;
            overflow: hidden;
        }


        /* Decorative circles */

        .order-page-header::before {
            content: "";

            position: absolute;

            width: 260px;
            height: 260px;

            right: -90px;
            bottom: -160px;

            border-radius: 50%;

            background: rgba(255, 255, 255, .08);
        }

        .order-page-header::after {
            content: "";

            position: absolute;

            width: 220px;
            height: 220px;

            right: 120px;
            top: -150px;

            border-radius: 50%;

            background: rgba(255, 255, 255, .06);
        }


        .order-header-left {
            display: flex;
            align-items: center;

            gap: 18px;

            position: relative;
            z-index: 2;
        }


        /* Header Icon */

        .order-header-icon {
            width: 62px;
            height: 62px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 18px;

            background: rgba(255, 255, 255, .15);

            border: 1px solid rgba(255, 255, 255, .22);

            font-size: 29px;

            backdrop-filter: blur(10px);

            box-shadow:
                0 8px 20px rgba(0, 0, 0, .08);
        }


        .order-header-left h4 {
            margin: 0;

            color: #fff;

            font-size: 23px;

            line-height: 1.4;

            font-weight: 800;

            letter-spacing: .2px;
        }


        .order-header-left p {
            margin: 5px 0 0;

            color: rgba(255, 255, 255, .82);

            font-size: 14px;

            line-height: 1.5;
        }


        /* Header Stat */

        .order-header-stat {
            position: relative;
            z-index: 2;

            min-width: 125px;

            text-align: center;

            padding: 12px 20px;

            border-radius: 16px;

            background: rgba(255, 255, 255, .13);

            border: 1px solid rgba(255, 255, 255, .20);

            backdrop-filter: blur(8px);
        }


        .order-header-stat span,
        .order-header-stat small {
            display: block;

            font-size: 12px;

            color: rgba(255, 255, 255, .76);

            font-weight: 500;
        }


        .order-header-stat strong {
            display: block;

            margin-top: 2px;

            font-size: 27px;

            line-height: 1.3;

            color: #fff;

            font-weight: 800;
        }


        /* =========================================================
       SUMMARY CARDS
       ========================================================= */

        .order-summary {
            display: flex;
            align-items: center;

            gap: 15px;

            padding: 19px;

            min-height: 105px;

            border-radius: 18px;

            background: #fff;

            border: 1px solid var(--border);

            box-shadow: var(--shadow-sm);

            transition:
                transform .3s ease,
                box-shadow .3s ease,
                border-color .3s ease;
        }


        .order-summary:hover {
            transform: translateY(-5px);

            border-color: #B8DDBB;

            box-shadow: var(--shadow-md);
        }


        .summary-symbol {
            width: 50px;
            height: 50px;

            display: flex;
            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 15px;

            font-size: 23px;
        }


        .order-summary span {
            display: block;

            margin-bottom: 3px;

            color: var(--text-muted);

            font-size: 13px;

            font-weight: 600;
        }


        .order-summary strong {
            display: block;

            font-size: 24px;

            line-height: 1.35;

            color: var(--text-dark);

            font-weight: 800;
        }


        .order-summary small {
            color: var(--text-light);

            font-size: 11px;
        }


        /* Summary Colors */

        .order-summary.total .summary-symbol {
            color: var(--agri-primary);
            background: var(--agri-light);
        }

        .order-summary.pending .summary-symbol {
            color: #D88900;
            background: var(--warning-bg);
        }

        .order-summary.approved .summary-symbol {
            color: var(--agri-dark);
            background: #E1F3E3;
        }

        .order-summary.completed .summary-symbol {
            color: var(--info);
            background: var(--info-bg);
        }


        /* =========================================================
       FILTER
       ========================================================= */

        .order-filter-box {
            padding: 20px;

            border-radius: 18px;

            background: #fff;

            border: 1px solid var(--border);

            box-shadow: var(--shadow-sm);
        }


        .filter-label {
            display: block;

            margin-bottom: 7px;

            color: var(--text-main);

            font-size: 13px;

            font-weight: 700;
        }


        .search-wrapper {
            position: relative;
        }


        .search-wrapper i {
            position: absolute;

            left: 14px;
            top: 50%;

            transform: translateY(-50%);

            color: #7C8B80;

            font-size: 16px;
        }


        .search-wrapper input {
            padding-left: 42px;
        }


        .order-filter-box .form-control,
        .order-filter-box .form-select {
            height: 44px;

            border-radius: 11px;

            border-color: #D8E3DA;

            color: var(--text-main);

            font-size: 13px;

            font-weight: 500;

            transition: .25s ease;
        }


        .order-filter-box .form-control:focus,
        .order-filter-box .form-select:focus {
            border-color: var(--agri-green);

            box-shadow:
                0 0 0 3px rgba(56, 142, 60, .10);
        }


        /* Filter Button */

        .order-filter-btn {
            height: 44px;

            border-radius: 11px;

            color: #fff;

            background:
                linear-gradient(135deg,
                    #2E7D32,
                    #43A047);

            border: none;

            font-size: 14px;

            font-weight: 700;

            box-shadow:
                0 5px 14px rgba(46, 125, 50, .20);

            transition: .3s ease;
        }


        .order-filter-btn:hover {
            color: #fff;

            transform: translateY(-2px);

            box-shadow:
                0 9px 20px rgba(46, 125, 50, .27);
        }


        /* Reset */

        .order-reset-btn {
            height: 44px;

            border-radius: 11px;

            background: #F4F7F4;

            color: #657268;

            font-size: 13px;

            font-weight: 600;

            border: 1px solid #DCE6DD;

            transition: .3s ease;
        }


        .order-reset-btn:hover {
            background: #E8F2E9;

            color: var(--agri-dark);

            border-color: #C4DCC6;
        }


        /* =========================================================
       ORDER CARD
       ========================================================= */

        .order-card {
            position: relative;

            height: 100%;

            padding: 22px;

            border-radius: 21px;

            background: #fff;

            border: 1px solid var(--border);

            box-shadow:
                0 9px 27px rgba(27, 94, 32, .065);

            overflow: hidden;

            animation: orderCardIn .6s ease both;

            animation-delay: var(--order-delay);

            transition:
                transform .35s ease,
                box-shadow .35s ease,
                border-color .35s ease;
        }


        /* Green top line */

        .order-card::before {
            content: "";

            position: absolute;

            top: 0;
            left: 0;

            width: 100%;
            height: 5px;

            background:
                linear-gradient(90deg,
                    #1B5E20,
                    #43A047,
                    #81C784);
        }


        .order-card:hover {
            transform: translateY(-8px);

            border-color: #B9D9BC;

            box-shadow: var(--shadow-lg);
        }


        @keyframes orderCardIn {

            from {
                opacity: 0;

                transform:
                    translateY(25px) scale(.97);
            }

            to {
                opacity: 1;

                transform:
                    translateY(0) scale(1);
            }
        }


        /* =========================================================
       ORDER CARD HEADER
       ========================================================= */

        .order-card-header {
            display: flex;

            align-items: flex-start;

            justify-content: space-between;

            gap: 12px;

            margin-bottom: 18px;
        }


        .order-number-label {
            display: block;

            color: #89968D;

            font-size: 11px;

            letter-spacing: 1px;

            font-weight: 800;
        }


        .order-card-header h5 {
            margin: 4px 0 0;

            color: var(--text-dark);

            font-size: 18px;

            line-height: 1.4;

            font-weight: 800;
        }


        /* =========================================================
       STATUS
       ========================================================= */

        .order-status {
            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 7px 11px;

            border-radius: 20px;

            font-size: 11px;

            font-weight: 700;

            white-space: nowrap;
        }


        .order-status-pending {
            color: #9A6500;

            background: #FFF4D6;

            border: 1px solid #F5E2A9;
        }


        .order-status-approved,
        .order-status-accepted {
            color: #216B29;

            background: #E4F4E6;

            border: 1px solid #C8E5CB;
        }


        .order-status-completed {
            color: #176B88;

            background: #E3F4FA;

            border: 1px solid #C5E7F0;
        }


        .order-status-rejected {
            color: #B32626;

            background: #FFEBEB;

            border: 1px solid #F4CCCC;
        }


        .order-status-cancelled {
            color: #68736C;

            background: #EFF2EF;

            border: 1px solid #DDE3DE;
        }


        /* =========================================================
       BUYER
       ========================================================= */

        .order-buyer {
            display: flex;

            align-items: center;

            gap: 12px;

            margin-bottom: 17px;
        }


        .buyer-mini-avatar {
            width: 47px;
            height: 47px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 14px;

            color: var(--agri-dark);

            background:
                linear-gradient(135deg,
                    #E8F5E9,
                    #F1F8E9);

            border: 1px solid #D4E9D5;

            font-size: 21px;
        }


        .order-buyer small {
            display: block;

            color: #89968D;

            font-size: 11px;
        }


        .order-buyer strong {
            display: block;

            color: var(--text-main);

            font-size: 14px;

            font-weight: 700;
        }


        .order-buyer span {
            color: #7E8A81;

            font-size: 11px;
        }


        /* =========================================================
       CROP
       ========================================================= */

        .crop-highlight {
            display: flex;

            align-items: center;

            gap: 12px;

            padding: 14px;

            margin-bottom: 16px;

            border-radius: 15px;

            background:
                linear-gradient(120deg,
                    #F1F8E9,
                    #E8F5E9);

            border: 1px solid #D4E9D5;

            transition: .3s ease;
        }


        .order-card:hover .crop-highlight {
            transform: translateX(4px);

            border-color: #B8D9BA;
        }


        .crop-icon {
            width: 43px;
            height: 43px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 12px;

            color: #2E7D32;

            background: #fff;

            border: 1px solid #D8E9D9;

            font-size: 21px;

            box-shadow:
                0 4px 10px rgba(46, 125, 50, .06);
        }


        .crop-highlight small {
            display: block;

            color: #708276;

            font-size: 11px;
        }


        .crop-highlight h5 {
            margin: 3px 0 0;

            color: #285D30;

            font-size: 16px;

            font-weight: 800;
        }


        /* =========================================================
       QUANTITY
       ========================================================= */

        .quantity-section {
            padding: 14px;

            margin-bottom: 16px;

            border-radius: 14px;

            background: #F7FAF7;

            border: 1px solid #E7EFE7;
        }


        .quantity-top {
            display: flex;

            align-items: center;
            justify-content: space-between;

            margin-bottom: 10px;
        }


        .quantity-top span {
            color: #69776D;

            font-size: 12px;

            font-weight: 600;
        }


        .quantity-top strong {
            color: #2E4634;

            font-size: 15px;

            font-weight: 800;
        }


        .quantity-bar {
            width: 100%;

            height: 8px;

            overflow: hidden;

            border-radius: 10px;

            background: #DFE9E0;
        }


        .quantity-progress {
            height: 100%;

            border-radius: inherit;

            background:
                linear-gradient(90deg,
                    #2E7D32,
                    #66BB6A);

            animation: progressGrow 1.2s ease;
        }


        @keyframes progressGrow {

            from {
                width: 0 !important;
            }

        }


        .quantity-caption {
            margin-top: 7px;

            color: #89968D;

            font-size: 10px;
        }


        /* =========================================================
       REQUIREMENT
       ========================================================= */

        .requirement-grid {
            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 10px;

            margin-bottom: 15px;
        }


        .requirement-box {
            display: flex;

            align-items: center;

            gap: 9px;

            padding: 11px;

            border-radius: 12px;

            background: #FAFCFA;

            border: 1px solid #E5ECE6;
        }


        .requirement-icon {
            width: 33px;
            height: 33px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            border-radius: 9px;

            font-size: 15px;
        }


        .requirement-icon.price {
            color: #2E7D32;

            background: #E6F4E7;
        }


        .requirement-icon.quality {
            color: #B77900;

            background: #FFF4D8;
        }


        .requirement-box small {
            display: block;

            color: #89968D;

            font-size: 10px;
        }


        .requirement-box strong {
            display: block;

            color: #39483E;

            font-size: 12px;

            margin-top: 2px;

            font-weight: 700;
        }


        /* =========================================================
       LOCATION
       ========================================================= */

        .delivery-location {
            display: flex;

            gap: 11px;

            padding: 12px;

            margin-bottom: 13px;

            border-radius: 13px;

            background: #F2F8F3;

            border: 1px solid #DDEBDE;
        }


        .location-pin {
            width: 35px;
            height: 35px;

            display: flex;

            align-items: center;
            justify-content: center;

            flex-shrink: 0;

            color: #2E7D32;

            background: #E4F2E5;

            border-radius: 9px;

            font-size: 17px;
        }


        .delivery-location small {
            display: block;

            color: #7C8B80;

            font-size: 10px;
        }


        .delivery-location p {
            margin: 3px 0;

            color: #405047;

            font-size: 12px;

            line-height: 1.5;

            font-weight: 700;
        }


        .delivery-location span {
            display: block;

            color: #7E8B82;

            font-size: 10px;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;
        }


        /* =========================================================
       DATE
       ========================================================= */

        .needed-date {
            display: flex;

            align-items: center;

            gap: 11px;

            padding: 11px;

            margin-bottom: 15px;

            border-radius: 12px;

            background: #FFF9E9;

            border: 1px solid #F2E6C7;
        }


        .date-icon {
            width: 35px;
            height: 35px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 9px;

            color: #B77900;

            background: #fff;

            font-size: 17px;
        }


        .needed-date small {
            display: block;

            color: #958363;

            font-size: 10px;
        }


        .needed-date strong {
            display: block;

            color: #665333;

            font-size: 13px;

            font-weight: 700;
        }


        .date-arrow {
            margin-left: auto;

            color: #B8A47C;

            font-size: 15px;
        }


        /* =========================================================
       ACTIONS
       ========================================================= */

        .order-actions {
            display: flex;

            gap: 9px;
        }


        .order-detail-btn {
            flex: 1;

            display: flex;

            align-items: center;
            justify-content: center;

            gap: 8px;

            padding: 11px;

            border-radius: 11px;

            text-decoration: none;

            color: #fff;

            background:
                linear-gradient(135deg,
                    #2E7D32,
                    #43A047);

            font-size: 13px;

            font-weight: 700;

            box-shadow:
                0 5px 13px rgba(46, 125, 50, .18);

            transition: .3s ease;
        }


        .order-detail-btn:hover {
            color: #fff;

            transform: translateY(-2px);

            background:
                linear-gradient(135deg,
                    #1B5E20,
                    #388E3C);

            box-shadow:
                0 9px 20px rgba(46, 125, 50, .25);
        }


        .order-edit-btn {
            width: 44px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 11px;

            color: #607064;

            background: #F0F5F1;

            border: 1px solid #DDE8DE;

            text-decoration: none;

            font-size: 16px;

            transition: .3s ease;
        }


        .order-edit-btn:hover {
            color: #1B5E20;

            background: #E4F1E5;

            border-color: #C5DDC7;

            transform: translateY(-2px);
        }


        /* =========================================================
       EMPTY STATE
       ========================================================= */

        .order-empty {
            padding: 80px 20px;

            text-align: center;

            border-radius: 22px;

            background:
                linear-gradient(135deg,
                    #F7FBF7,
                    #F0F7F1);

            border: 1px dashed #C8DCCB;
        }


        .empty-order-icon {
            width: 88px;
            height: 88px;

            display: flex;

            align-items: center;
            justify-content: center;

            margin: 0 auto 20px;

            border-radius: 25px;

            color: #2E7D32;

            background: #E5F3E6;

            border: 1px solid #D0E7D2;

            font-size: 35px;

            animation:
                emptyOrderFloat 2.5s infinite ease-in-out;
        }


        @keyframes emptyOrderFloat {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }

        }


        .order-empty h5 {
            color: #34443A;

            font-size: 18px;

            font-weight: 800;
        }


        .order-empty p {
            color: #7F8B83;

            font-size: 13px;

            line-height: 1.6;
        }


        /* =========================================================
       RESPONSIVE
       ========================================================= */

        @media (max-width: 767px) {

            .order-page-header {
                flex-direction: column;

                align-items: flex-start;

                gap: 17px;

                padding: 22px;
            }


            .order-header-left h4 {
                font-size: 20px;
            }


            .order-header-left p {
                font-size: 13px;
            }


            .order-header-stat {
                width: 100%;

                min-width: unset;
            }


            .order-card {
                padding: 19px;
            }

        }


        @media (max-width: 480px) {

            .order-page-header {
                padding: 20px;
            }


            .order-header-icon {
                width: 55px;
                height: 55px;

                font-size: 25px;
            }


            .order-header-left h4 {
                font-size: 18px;
            }


            .order-summary strong {
                font-size: 21px;
            }


            .order-card {
                padding: 17px;
            }


            .order-card-header h5 {
                font-size: 16px;
            }


            .requirement-grid {
                grid-template-columns: 1fr;
            }


            .order-status {
                font-size: 10px;

                padding: 6px 9px;
            }


            .order-detail-btn {
                font-size: 12px;
            }

        }


        /* =========================================================
       BETTER READABILITY
       ========================================================= */

        /* Myanmar text တွေအတွက် overall readability */

        .order-card,
        .order-summary,
        .order-filter-box,
        .order-page-header {

            font-family:
                "Noto Sans Myanmar",
                "Myanmar Text",
                "Pyidaungsu",
                sans-serif;
        }


        /* Form placeholder */

        .order-filter-box input::placeholder {
            color: #9AA69D;

            font-size: 13px;
        }


        /* Selection */

        .order-filter-box .form-control::selection,
        .order-filter-box .form-select::selection {
            background: #C8E6C9;
        }


        /* Smooth focus */

        button:focus,
        a:focus,
        input:focus,
        select:focus {
            outline: none;
        }
    </style>
@endsection
@section('content')
    {{-- =========================================================
        ADMIN - BUYER ORDER LIST
    ========================================================= --}}

    <div class="container-fluid py-4">


        {{-- =====================================================
            PAGE HEADER
        ====================================================== --}}

        <div class="order-page-header mb-4">

            <div class="order-header-left">

                <div class="order-header-icon">
                    <i class="ti ti-file-invoice"></i>
                </div>

                <div>

                    <h4 class="mb-1">
                        ဝယ်ယူရန်တောင်းဆိုချက်များ
                    </h4>

                    <p class="mb-0">
                        Buyer များ၏ သီးနှံဝယ်ယူရန် လိုအပ်ချက်များကို
                        စီမံခန့်ခွဲနိုင်ပါသည်။
                    </p>

                </div>

            </div>


            <div class="order-header-stat">

                <span>
                    စုစုပေါင်း
                </span>

                <strong>
                    {{ $totalOrders }}
                </strong>

                <small>
                    Orders
                </small>

            </div>

        </div>



        {{-- =====================================================
            SUMMARY
        ====================================================== --}}

        <div class="row g-3 mb-4">

            {{-- Total --}}
            <div class="col-12 col-sm-6 col-xl-3">

                <div class="order-summary total">

                    <div class="summary-symbol">
                        <i class="ti ti-files"></i>
                    </div>

                    <div>

                        <span>
                            စုစုပေါင်း
                        </span>

                        <strong>
                            {{ $totalOrders }}
                        </strong>

                        <small>
                            ဝယ်ယူရန်တောင်းဆိုချက်
                        </small>

                    </div>

                </div>

            </div>


            {{-- Pending --}}
            <div class="col-12 col-sm-6 col-xl-3">

                <div class="order-summary pending">

                    <div class="summary-symbol">
                        <i class="ti ti-clock"></i>
                    </div>

                    <div>

                        <span>
                            စောင့်ဆိုင်းနေသည်
                        </span>

                        <strong>
                            {{ $pendingOrders }}
                        </strong>

                        <small>
                            Pending Orders
                        </small>

                    </div>

                </div>

            </div>


            {{-- Approved --}}
            <div class="col-12 col-sm-6 col-xl-3">

                <div class="order-summary approved">

                    <div class="summary-symbol">
                        <i class="ti ti-circle-check"></i>
                    </div>

                    <div>

                        <span>
                            အတည်ပြုထားသည်
                        </span>

                        <strong>
                            {{ $approvedOrders }}
                        </strong>

                        <small>
                            Approved Orders
                        </small>

                    </div>

                </div>

            </div>


            {{-- Completed --}}
            <div class="col-12 col-sm-6 col-xl-3">

                <div class="order-summary completed">

                    <div class="summary-symbol">
                        <i class="ti ti-package"></i>
                    </div>

                    <div>

                        <span>
                            ပြီးစီးပြီး
                        </span>

                        <strong>
                            {{ $completedOrders }}
                        </strong>

                        <small>
                            Completed Orders
                        </small>

                    </div>

                </div>

            </div>

        </div>



        {{-- =====================================================
            SEARCH + FILTER
        ====================================================== --}}

        <div class="order-filter-box mb-4">

            <form method="GET">

                <div class="row g-3 align-items-end">

                    {{-- Search --}}
                    <div class="col-lg-5">

                        <label class="filter-label">
                            ရှာဖွေရန်
                        </label>

                        <div class="search-wrapper">

                            <i class="ti ti-search"></i>

                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="Buyer / သီးနှံ / မြို့နယ် ရှာရန်...">

                        </div>

                    </div>


                    {{-- Status --}}
                    <div class="col-lg-3">

                        <label class="filter-label">
                            Status
                        </label>

                        <select name="status" class="form-select">

                            <option value="">
                                Status အားလုံး
                            </option>

                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                စောင့်ဆိုင်းနေသည်
                            </option>

                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                                အတည်ပြုထားသည်
                            </option>

                            <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>
                                လက်ခံထားသည်
                            </option>

                            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>
                                ပြီးစီးပြီး
                            </option>

                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                ပို့ဆောင်ပြီး
                            </option>

                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                ပယ်ချထားသည်
                            </option>

                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>
                                ပယ်ဖျက်ထားသည်
                            </option>

                        </select>

                    </div>


                    {{-- Button --}}
                    <div class="col-lg-2">

                        <button type="submit" class="btn order-filter-btn w-100">

                            <i class="ti ti-filter me-1"></i>

                            စစ်ထုတ်မည်

                        </button>

                    </div>


                    {{-- Reset --}}
                    <div class="col-lg-2">

                        <a href="{{ url()->current() }}" class="btn order-reset-btn w-100">

                            <i class="ti ti-refresh me-1"></i>

                            ပြန်စမည်

                        </a>

                    </div>

                </div>

            </form>

        </div>



        {{-- =====================================================
            ORDER CARDS
        ====================================================== --}}

        <div class="row g-4">

            @forelse ($orderList as $index => $order)
                @php

                    $status = strtolower($order->status ?? 'pending');

                    $statusData = [
                        'pending' => [
                            'text' => 'စောင့်ဆိုင်းနေသည်',
                            'class' => 'order-status-pending',
                            'icon' => 'ti-clock',
                        ],

                        'approved' => [
                            'text' => 'အတည်ပြုထားသည်',
                            'class' => 'order-status-approved',
                            'icon' => 'ti-circle-check',
                        ],

                        'accepted' => [
                            'text' => 'လက်ခံထားသည်',
                            'class' => 'order-status-accepted',
                            'icon' => 'ti-thumb-up',
                        ],

                        'completed' => [
                            'text' => 'ပြီးစီးပြီး',
                            'class' => 'order-status-completed',
                            'icon' => 'ti-check',
                        ],

                        'delivered' => [
                            'text' => 'ပို့ဆောင်ပြီး',
                            'class' => 'order-status-completed',
                            'icon' => 'ti-package',
                        ],

                        'rejected' => [
                            'text' => 'ပယ်ချထားသည်',
                            'class' => 'order-status-rejected',
                            'icon' => 'ti-x',
                        ],

                        'cancelled' => [
                            'text' => 'ပယ်ဖျက်ထားသည်',
                            'class' => 'order-status-cancelled',
                            'icon' => 'ti-ban',
                        ],
                    ];

                    $currentStatus = $statusData[$status] ?? $statusData['pending'];

                @endphp


                <div class="col-12 col-md-6 col-xl-4" style="--order-delay: {{ $index * 0.07 }}s">

                    <div class="order-card">


                        {{-- =================================================
                            CARD HEADER
                        ================================================== --}}

                        <div class="order-card-header">

                            <div>

                                <span class="order-number-label">
                                    ORDER REQUEST
                                </span>

                                <h5>
                                    ORD - {{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                </h5>

                            </div>


                            <div class="order-status
                                {{ $currentStatus['class'] }}">

                                <i class="ti {{ $currentStatus['icon'] }}"></i>

                                {{ $currentStatus['text'] }}

                            </div>

                        </div>


                        {{-- =================================================
                            BUYER
                        ================================================== --}}

                        <div class="order-buyer">

                            <div class="buyer-mini-avatar">

                                <i class="ti ti-building-store"></i>

                            </div>

                            <div>

                                <small>
                                    ဝယ်ယူသူ
                                </small>

                                <strong class=" fw-bold fs-4">
                                    {{ $order->business_name ?? 'Buyer' }}
                                </strong>

                                <h5>
                                    {{ enToMmNumber($order->phone) ?? 'ဖုန်းမရှိပါ' }}
                                </h5>

                            </div>

                        </div>


                        {{-- =================================================
                            CROP
                        ================================================== --}}

                        <div class="crop-highlight">

                            <div class="crop-icon">

                                <i class="ti ti-plant-2"></i>

                            </div>

                            <div>

                                <small>
                                    လိုအပ်သောသီးနှံ
                                </small>

                                <h5>
                                    {{ $order->crop_name ?? '-' }}
                                </h5>

                            </div>

                        </div>


                        {{-- =================================================
                            QUANTITY
                        ================================================== --}}

                        <div class="quantity-section">

                            <div class="quantity-top">

                                <span>
                                    လိုအပ်သောပမာဏ
                                </span>

                                <strong class=" fs-4">
                                    {{ enToMmNumber(number_format($order->quantity_required ?? 0, 0)) }}
                                    {{-- {{ $order->unit ?? '' }} --}}
                                    @if ($order->unit == 'basket')
                                        တင်း
                                    @elseif ($order->unit == 'viss')
                                        ပိဿာ
                                    @elseif ($order->unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($order->unit == 'ton')
                                        တန်
                                    @endif
                                </strong>

                            </div>


                            <div class="quantity-bar">

                                <div class="quantity-progress" style="width: 72%">
                                </div>

                            </div>


                            <div class="quantity-caption">
                                ဝယ်ယူရန်လိုအပ်သော ပမာဏ
                            </div>

                        </div>


                        {{-- =================================================
                            PRICE + QUALITY
                        ================================================== --}}

                        <div class="requirement-grid">

                            {{-- Price --}}
                            <div class="requirement-box">

                                <div class="requirement-icon price">

                                    <i class="ti ti-currency-dollar"></i>

                                </div>

                                <div>

                                    <small>
                                        မျှော်မှန်းဈေးနှုန်း(တစ်ယူနစ်)
                                    </small>

                                    <strong class=" fs-4">

                                        @if ($order->expected_price_range !== null)
                                            {{ enToMmNumber(number_format($order->expected_price_range, 0)) }}
                                        @else
                                            မသတ်မှတ်ရသေး
                                        @endif

                                    </strong>

                                </div>

                            </div>


                            {{-- Quality --}}
                            <div class="requirement-box">

                                <div class="requirement-icon quality">

                                    <i class="ti ti-star"></i>

                                </div>

                                <div>

                                    <small>
                                        အရည်အသွေး
                                    </small>

                                    <strong class=" fs-4">
                                        {{ $order->quality_requirement ?? 'မသတ်မှတ်ရသေး' }}
                                    </strong>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                            LOCATION
                        ================================================== --}}

                        <div class="delivery-location">

                            <div class="location-pin">

                                <i class="ti ti-map-pin"></i>

                            </div>

                            <div>

                                <small>
                                    ပို့ဆောင်ရမည့်နေရာ
                                </small>

                                <p>

                                    {{ $order->township ?? '-' }},
                                    {{ $order->state_region ?? '-' }}

                                </p>

                                <span>

                                    {{ $order->address ?? '-' }}

                                </span>

                            </div>

                        </div>


                        {{-- =================================================
                            NEEDED DATE
                        ================================================== --}}

                        <div class="needed-date">

                            <div class="date-icon">

                                <i class="ti ti-calendar-event"></i>

                            </div>

                            <div>

                                <small>
                                    လိုအပ်သည့်ရက်
                                </small>

                                <strong>

                                    @if ($order->needed_by_date)
                                        {{ \Carbon\Carbon::parse($order->needed_by_date)->format('d M Y') }}
                                    @else
                                        မသတ်မှတ်ရသေး
                                    @endif

                                </strong>

                            </div>

                            <i class="ti ti-arrow-right date-arrow"></i>

                        </div>


                        {{-- =================================================
                            ACTIONS
                        ================================================== --}}

                        <div class="order-actions">

                            <a href="{{ route('buyer#orderDetail', $order->id) }}" class="order-detail-btn">

                                <i class="ti ti-eye"></i>

                                အသေးစိတ်ကြည့်ရန်

                            </a>

                            <span>
                                {!! QrCode::size(70)->generate(route('buyer#orderDetail', $order->id)) !!}
                            </span>

                            {{-- {{ route('buyer#orderEdit', $order->id) }} --}}

                            {{-- <a href="" class="order-edit-btn text-warning fs-3">

                                <i class="ti ti-edit"></i>

                            </a> --}}

                        </div>

                    </div>

                </div>


            @empty


                {{-- =================================================
                    EMPTY
                ================================================== --}}

                <div class="col-12">

                    <div class="order-empty">

                        <div class="empty-order-icon">

                            <i class="ti ti-file-off"></i>

                        </div>

                        <h5>
                            ဝယ်ယူရန်တောင်းဆိုချက် မရှိသေးပါ
                        </h5>

                        <p>
                            လက်ရှိတွင် ပြသရန် Buyer Order မရှိသေးပါ။
                        </p>

                    </div>

                </div>
            @endforelse

        </div>

    </div>
@endsection
