@extends('admin.layout.main')

@section('css')
    <style>
        /* =========================================================
                                   DRIVER MANAGEMENT PAGE
                                ========================================================= */

        .driver-page {
            min-height: 100vh;

            background:
                radial-gradient(circle at 10% 10%,
                    rgba(13, 110, 253, .08),
                    transparent 30%),
                radial-gradient(circle at 90% 20%,
                    rgba(25, 135, 84, .08),
                    transparent 30%),
                linear-gradient(135deg,
                    #f5f9ff 0%,
                    #f8fbff 50%,
                    #f5faf7 100%);

            animation: pageFadeIn .6s ease;
        }


        /* =========================================================
                                   PAGE HEADER
                                ========================================================= */

        .driver-header {
            position: relative;

            overflow: hidden;

            padding: 24px 28px;

            border-radius: 18px;

            background:
                linear-gradient(135deg,
                    rgba(255, 255, 255, .95),
                    rgba(244, 248, 255, .9));

            border: 1px solid rgba(255, 255, 255, .8);

            box-shadow:
                0 10px 35px rgba(0, 0, 0, .06);

            transition: all .35s ease;
        }


        .driver-header:hover {

            transform: translateY(-2px);

            box-shadow:
                0 15px 40px rgba(13, 110, 253, .10);

        }


        .driver-header::after {

            content: "";

            position: absolute;

            width: 160px;
            height: 160px;

            right: -60px;
            top: -70px;

            border-radius: 50%;

            background:
                rgba(13, 110, 253, .08);

            animation:
                floatingCircle 5s ease-in-out infinite;

        }


        .driver-title-icon {

            width: 48px;
            height: 48px;

            display: inline-flex;

            align-items: center;
            justify-content: center;

            border-radius: 14px;

            background:
                linear-gradient(135deg,
                    #0d6efd,
                    #4dabf7);

            color: white;

            box-shadow:
                0 8px 20px rgba(13, 110, 253, .25);

            animation:
                iconPulse 3s infinite;

        }


        /* =========================================================
                                   COMMON CARD
                                ========================================================= */

        .modern-card {

            border: 0 !important;

            border-radius: 18px !important;

            background:
                rgba(255, 255, 255, .92) !important;

            box-shadow:
                0 8px 30px rgba(0, 0, 0, .055);

            transition:
                transform .35s ease,
                box-shadow .35s ease;

            overflow: hidden;

        }


        .modern-card:hover {

            transform: translateY(-4px);

            box-shadow:
                0 15px 40px rgba(0, 0, 0, .09);

        }


        /* =========================================================
                                   SUMMARY CARDS
                                ========================================================= */

        .summary-card {

            position: relative;

            min-height: 145px;

            padding: 20px;

            border-radius: 18px;

            background:
                rgba(255, 255, 255, .95);

            border:
                1px solid rgba(255, 255, 255, .8);

            box-shadow:
                0 8px 25px rgba(0, 0, 0, .055);

            display: flex;

            align-items: center;

            gap: 15px;

            overflow: hidden;

            transition:
                transform .35s ease,
                box-shadow .35s ease;

            animation:
                summaryFadeIn .6s ease both;

        }


        .summary-card:hover {

            transform:
                translateY(-7px);

            box-shadow:
                0 15px 35px rgba(0, 0, 0, .10);

        }


        .summary-card::after {

            content: "";

            position: absolute;

            width: 90px;
            height: 90px;

            right: -35px;
            bottom: -35px;

            border-radius: 50%;

            background: currentColor;

            opacity: .06;

            transition:
                transform .4s ease;

        }


        .summary-card:hover::after {

            transform:
                scale(1.5);

        }


        .summary-icon {

            width: 52px;
            height: 52px;

            min-width: 52px;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 15px;

            font-size: 20px;

            transition:
                transform .35s ease;

        }


        .summary-card:hover .summary-icon {

            transform:
                rotate(-7deg) scale(1.1);

        }


        .summary-content {

            position: relative;

            z-index: 2;

        }


        .summary-label {

            display: block;

            font-size: 12px;

            font-weight: 600;

            color: #6c757d;

            margin-bottom: 3px;

        }


        .summary-number {

            margin: 0;

            font-size: 27px;

            font-weight: 700;

            line-height: 1.2;

        }


        .summary-content small {

            color: #adb5bd;

            font-size: 11px;

        }


        /* Summary Colors */

        .summary-total {
            color: #0d6efd;
        }

        .summary-total .summary-icon {

            background: #e7f1ff;

            color: #0d6efd;

        }


        .summary-pending {
            color: #997404;
        }

        .summary-pending .summary-icon {

            background: #fff3cd;

            color: #997404;

        }


        .summary-approved {
            color: #146c43;
        }

        .summary-approved .summary-icon {

            background: #d1e7dd;

            color: #146c43;

        }


        .summary-rejected {
            color: #b02a37;
        }

        .summary-rejected .summary-icon {

            background: #f8d7da;

            color: #b02a37;

        }


        .summary-suspended {
            color: #495057;
        }

        .summary-suspended .summary-icon {

            background: #e9ecef;

            color: #495057;

        }


        .summary-online {
            color: #198754;
        }

        .summary-online .summary-icon {

            background: #d1e7dd;

            color: #198754;

        }


        /* Summary Stagger Animation */

        .summary-card:nth-child(1) {
            animation-delay: .05s;
        }

        .summary-card:nth-child(2) {
            animation-delay: .10s;
        }

        .summary-card:nth-child(3) {
            animation-delay: .15s;
        }

        .summary-card:nth-child(4) {
            animation-delay: .20s;
        }

        .summary-card:nth-child(5) {
            animation-delay: .25s;
        }

        .summary-card:nth-child(6) {
            animation-delay: .30s;
        }


        /* =========================================================
                                   FILTER
                                ========================================================= */

        .filter-card {

            position: relative;

        }


        .filter-card::before {

            content: "";

            position: absolute;

            left: 0;
            top: 0;

            width: 100%;
            height: 4px;

            background:
                linear-gradient(90deg,
                    #0d6efd,
                    #20c997,
                    #0d6efd);

            background-size: 200% 100%;

            animation:
                gradientMove 4s linear infinite;

        }


        .form-control,
        .form-select {

            border-radius: 11px;

            border:
                1px solid #dee2e6;

            padding:
                10px 13px;

            transition:
                border-color .25s ease,
                box-shadow .25s ease,
                transform .25s ease;

        }


        .form-control:hover,
        .form-select:hover {

            border-color:
                #9ec5fe;

        }


        .form-control:focus,
        .form-select:focus {

            border-color:
                #0d6efd;

            box-shadow:
                0 0 0 4px rgba(13, 110, 253, .10);

            transform:
                translateY(-1px);

        }


        /* =========================================================
                                   FILTER BUTTON
                                ========================================================= */

        .filter-btn {

            border-radius: 11px;

            border: 0;

            background:
                linear-gradient(135deg,
                    #0d6efd,
                    #4dabf7);

            box-shadow:
                0 7px 18px rgba(13, 110, 253, .20);

            transition:
                transform .25s ease,
                box-shadow .25s ease;

        }


        .filter-btn:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 12px 25px rgba(13, 110, 253, .30);

        }


        .filter-btn:active {

            transform:
                translateY(0);

        }


        /* =========================================================
                                   ALERT
                                ========================================================= */

        .modern-alert {

            border: 0;

            border-radius: 14px;

            box-shadow:
                0 8px 25px rgba(0, 0, 0, .05);

            animation:
                alertSlideDown .5s ease;

        }


        /* =========================================================
                                   TABLE
                                ========================================================= */

        .driver-table {

            border-collapse:
                separate;

            border-spacing:
                0 5px;

        }


        .driver-table thead th {

            border: 0;

            padding:
                16px 14px;

            background:
                linear-gradient(135deg,
                    #f8f9fa,
                    #eef4ff);

            color:
                #495057;

            font-size:
                13px;

            font-weight:
                600;

            letter-spacing:
                .2px;

        }


        .driver-table tbody tr {

            background:
                white;

            transition:
                transform .25s ease,
                box-shadow .25s ease,
                background .25s ease;

            animation:
                rowFadeIn .5s ease both;

        }


        .driver-table tbody tr:hover {

            background:
                #f8fbff;

            transform:
                scale(1.003);

            box-shadow:
                0 7px 22px rgba(13, 110, 253, .07);

        }


        .driver-table tbody td {

            padding:
                15px 14px;

            border-top:
                1px solid #f1f3f5;

            border-bottom:
                1px solid #f1f3f5;

        }


        .driver-table tbody tr td:first-child {

            border-left:
                1px solid #f1f3f5;

            border-radius:
                12px 0 0 12px;

        }


        .driver-table tbody tr td:last-child {

            border-right:
                1px solid #f1f3f5;

            border-radius:
                0 12px 12px 0;

        }


        /* =========================================================
                                   DRIVER AVATAR
                                ========================================================= */

        .driver-avatar {

            width: 42px;
            height: 42px;

            flex-shrink: 0;

            display: flex;

            align-items: center;
            justify-content: center;

            border-radius: 13px;

            background:
                linear-gradient(135deg,
                    #0d6efd,
                    #6ea8fe);

            color:
                white;

            font-weight:
                700;

            box-shadow:
                0 5px 15px rgba(13, 110, 253, .18);

            transition:
                transform .3s ease;

        }


        .driver-table tr:hover .driver-avatar {

            transform:
                rotate(-5deg) scale(1.08);

        }


        /* =========================================================
                                   STATUS BADGES
                                ========================================================= */

        .status-badge {

            display:
                inline-flex;

            align-items:
                center;

            gap:
                6px;

            padding:
                7px 11px;

            border-radius:
                50px;

            font-size:
                12px;

            font-weight:
                600;

            transition:
                transform .25s ease;

        }


        .status-badge:hover {

            transform:
                translateY(-2px);

        }


        .status-pending {

            background:
                #fff3cd;

            color:
                #997404;

        }


        .status-approved {

            background:
                #d1e7dd;

            color:
                #146c43;

        }


        .status-rejected {

            background:
                #f8d7da;

            color:
                #b02a37;

        }


        .status-suspended {

            background:
                #e2e3e5;

            color:
                #41464b;

        }


        .status-online {

            background:
                #d1e7dd;

            color:
                #146c43;

        }


        .status-offline {

            background:
                #e9ecef;

            color:
                #6c757d;

        }


        .status-dot {

            width:
                7px;

            height:
                7px;

            border-radius:
                50%;

            background:
                currentColor;

        }


        .online-dot {

            animation:
                onlinePulse 1.8s infinite;

        }


        /* =========================================================
                                   ACTION BUTTONS
                                ========================================================= */

        .action-btn {

            border-radius:
                9px;

            transition:
                transform .25s ease,
                box-shadow .25s ease;

        }


        .action-btn:hover {

            transform:
                translateY(-3px);

            box-shadow:
                0 6px 15px rgba(0, 0, 0, .12);

        }


        .action-btn:active {

            transform:
                translateY(0);

        }


        /* =========================================================
                                   PAGINATION
                                ========================================================= */

        .pagination {

            gap:
                5px;

        }


        .pagination .page-link {

            border:
                0;

            border-radius:
                9px !important;

            color:
                #495057;

            transition:
                background .25s ease,
                transform .25s ease;

        }


        .pagination .page-link:hover {

            background:
                #e9f2ff;

            color:
                #0d6efd;

            transform:
                translateY(-2px);

        }


        .pagination .active .page-link {

            background:
                linear-gradient(135deg,
                    #0d6efd,
                    #4dabf7);

            color:
                white;

            box-shadow:
                0 5px 15px rgba(13, 110, 253, .20);

        }


        /* =========================================================
                                   EMPTY STATE
                                ========================================================= */

        .empty-state {

            padding:
                60px 20px;

        }


        .empty-icon {

            width:
                75px;

            height:
                75px;

            margin:
                auto;

            display:
                flex;

            align-items:
                center;

            justify-content:
                center;

            border-radius:
                50%;

            background:
                #f1f3f5;

            color:
                #adb5bd;

            font-size:
                28px;

            animation:
                floatingIcon 3s ease-in-out infinite;

        }


        /* =========================================================
                                   ANIMATIONS
                                ========================================================= */

        @keyframes pageFadeIn {

            from {

                opacity:
                    0;

                transform:
                    translateY(15px);

            }

            to {

                opacity:
                    1;

                transform:
                    translateY(0);

            }

        }


        @keyframes summaryFadeIn {

            from {

                opacity:
                    0;

                transform:
                    translateY(20px);

            }

            to {

                opacity:
                    1;

                transform:
                    translateY(0);

            }

        }


        @keyframes rowFadeIn {

            from {

                opacity:
                    0;

                transform:
                    translateY(8px);

            }

            to {

                opacity:
                    1;

                transform:
                    translateY(0);

            }

        }


        @keyframes alertSlideDown {

            from {

                opacity:
                    0;

                transform:
                    translateY(-15px);

            }

            to {

                opacity:
                    1;

                transform:
                    translateY(0);

            }

        }


        @keyframes floatingCircle {

            0%,
            100% {

                transform:
                    translateY(0);

            }

            50% {

                transform:
                    translateY(15px);

            }

        }


        @keyframes floatingIcon {

            0%,
            100% {

                transform:
                    translateY(0);

            }

            50% {

                transform:
                    translateY(-7px);

            }

        }


        @keyframes iconPulse {

            0%,
            100% {

                box-shadow:
                    0 8px 20px rgba(13, 110, 253, .25);

            }

            50% {

                box-shadow:
                    0 8px 28px rgba(13, 110, 253, .40);

            }

        }


        @keyframes onlinePulse {

            0% {

                box-shadow:
                    0 0 0 0 rgba(25, 135, 84, .45);

            }

            70% {

                box-shadow:
                    0 0 0 7px rgba(25, 135, 84, 0);

            }

            100% {

                box-shadow:
                    0 0 0 0 rgba(25, 135, 84, 0);

            }

        }


        @keyframes gradientMove {

            0% {

                background-position:
                    0% 50%;

            }

            100% {

                background-position:
                    200% 50%;

            }

        }


        /* =========================================================
                                   RESPONSIVE
                                ========================================================= */

        @media (max-width: 768px) {

            .driver-header {

                padding:
                    20px;

            }

            .driver-table {

                min-width:
                    1000px;

            }

            .filter-btn {

                margin-top:
                    5px;

            }

        }


        @media (max-width: 576px) {

            .summary-card {

                min-height:
                    125px;

                padding:
                    16px;

            }

            .summary-icon {

                width:
                    45px;

                height:
                    45px;

                min-width:
                    45px;

            }

            .summary-number {

                font-size:
                    23px;

            }

        }


        @media (prefers-reduced-motion: reduce) {

            *,
            *::before,
            *::after {

                animation-duration:
                    .01ms !important;

                animation-iteration-count:
                    1 !important;

                transition-duration:
                    .01ms !important;

            }

        }


        /* ================================
           Driver Table Wrapper
        ================================= */

        .driver-table-wrapper {
            width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            -webkit-overflow-scrolling: touch;
        }


        /* ================================
           Main Table
        ================================= */

        .driver-table {
            width: 100%;
            min-width: 1450px;
            table-layout: auto;
            white-space: nowrap;
        }


        /* ================================
           Table Header
        ================================= */

        .driver-table thead th {

            white-space: nowrap;

            vertical-align: middle;

            padding: 14px 12px;

            font-size: 14px;

            font-weight: 700;

        }


        /* ================================
           Table Body
        ================================= */

        .driver-table tbody td {

            white-space: nowrap;

            vertical-align: middle;

            padding: 14px 12px;

        }


        /* ================================
           Column Width
        ================================= */

        .driver-id-col {
            width: 60px;
        }

        .driver-name-col {
            min-width: 230px;
        }

        .driver-phone-col {
            min-width: 150px;
        }

        .driver-nrc-col {
            min-width: 160px;
        }

        .driver-license-col {
            min-width: 180px;
        }

        .driver-vehicle-col {
            min-width: 190px;
        }

        .driver-status-col {
            min-width: 170px;
        }

        .driver-online-col {
            min-width: 150px;
        }

        .driver-action-col {
            min-width: 230px;
        }


        /* ================================
           Driver Information
        ================================= */

        .driver-info {
            min-width: 210px;
        }


        .driver-text {
            min-width: 0;
        }


        .driver-text small,
        .driver-text div {
            white-space: nowrap;
        }


        /* ================================
           Avatar
        ================================= */

        .driver-avatar {
            width: 42px;
            height: 42px;

            min-width: 42px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            font-weight: 700;

            font-size: 16px;
        }


        /* ================================
           Status
        ================================= */

        .status-badge-custom {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            white-space: nowrap;

            min-width: max-content;

            padding: 7px 10px;

            line-height: 1.2;

        }


        /* ================================
           Online Status
        ================================= */

        .status-badge {

            display: inline-flex;

            align-items: center;

            justify-content: center;

            gap: 5px;

            white-space: nowrap;

            min-width: max-content;

        }


        /* ================================
           Action Buttons
        ================================= */

        .driver-actions {

            display: flex;

            align-items: center;

            justify-content: center;

            min-width: max-content;

        }


        .driver-actions form {

            margin: 0;

            flex-shrink: 0;

        }


        .driver-actions .btn {

            white-space: nowrap;

            min-width: max-content;

        }


        /* ================================
           Badge
        ================================= */

        .driver-table .badge {

            white-space: nowrap;

            display: inline-flex;

            align-items: center;

        }


        /* ================================
           Mobile / Small Screen
        ================================= */

        @media (max-width: 1200px) {

            .driver-table {
                min-width: 1450px;
            }

        }


        @media (max-width: 768px) {

            .driver-table {
                min-width: 1400px;
            }

            .driver-table thead th,
            .driver-table tbody td {
                padding: 12px 10px;
            }

        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-4 driver-page">

        {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}

        <div class="driver-header mb-4">

            <div class="d-flex align-items-center">

                <div class="driver-title-icon me-3">

                    <i class="fa-solid fa-id-card"></i>

                </div>

                <div>

                    <h4 class="fw-bold mb-1">

                        Driver Management

                    </h4>

                    <p class="text-muted mb-0">

                        ယာဉ်မောင်းများကို စီမံခန့်ခွဲခြင်း

                    </p>

                </div>

            </div>

        </div>


        {{-- =====================================================
        SUMMARY CARDS
    ====================================================== --}}

        <div class="row g-3 mb-4">


            {{-- Total --}}
            <div class="col-xl-2 col-md-4 col-sm-6">

                <div class="summary-card summary-total">

                    <div class="summary-icon">

                        <i class="fa-solid fa-users"></i>

                    </div>

                    <div class="summary-content">

                        <span class="summary-label">

                            Driver စုစုပေါင်း

                        </span>

                        <h3 class="summary-number">

                            {{ enToMmNumber($driverSummary['total']) }}

                        </h3>

                        <small>

                            မှတ်ပုံတင်ထားသော ယာဉ်မောင်းများ

                        </small>

                    </div>

                </div>

            </div>


            {{-- Pending --}}
            <div class="col-xl-2 col-md-4 col-sm-6">

                <div class="summary-card summary-pending">

                    <div class="summary-icon">

                        <i class="fa-solid fa-clock"></i>

                    </div>

                    <div class="summary-content">

                        <span class="summary-label">

                            စောင့်ဆိုင်းနေသည်

                        </span>

                        <h3 class="summary-number">

                            {{ enToMmNumber($driverSummary['pending']) }}

                        </h3>

                        <small>

                            အတည်ပြုရန် စောင့်ဆိုင်းခြင်းများ

                        </small>

                    </div>

                </div>

            </div>


            {{-- Approved --}}
            <div class="col-xl-2 col-md-4 col-sm-6">

                <div class="summary-card summary-approved">

                    <div class="summary-icon">

                        <i class="fa-solid fa-circle-check"></i>

                    </div>

                    <div class="summary-content">

                        <span class="summary-label">

                            အတည်ပြုပြီး

                        </span>

                        <h3 class="summary-number">

                            {{-- {{ enToMmNumber($driverSummary['approved']) }} --}}

                        </h3>

                        <small>

                            အသုံးပြုခွင့်ရ ယာဉ်မောင်းများ

                        </small>

                    </div>

                </div>

            </div>


            {{-- Rejected --}}
            <div class="col-xl-2 col-md-4 col-sm-6">

                <div class="summary-card summary-rejected">

                    <div class="summary-icon">

                        <i class="fa-solid fa-circle-xmark"></i>

                    </div>

                    <div class="summary-content">

                        <span class="summary-label">

                            ပယ်ချထားသည်

                        </span>

                        <h3 class="summary-number">

                            {{ enToMmNumber($driverSummary['rejected']) }}

                        </h3>

                        <small>

                            ပယ်ချထားသော ယာဉ်မောင်းများ

                        </small>

                    </div>

                </div>

            </div>


            {{-- Suspended --}}
            <div class="col-xl-2 col-md-4 col-sm-6">

                <div class="summary-card summary-suspended">

                    <div class="summary-icon">

                        <i class="fa-solid fa-ban"></i>

                    </div>

                    <div class="summary-content">

                        <span class="summary-label">

                            ယာယီရပ်ဆိုင်းထားသည်

                        </span>

                        <h3 class="summary-number">

                            {{ enToMmNumber($driverSummary['suspended']) }}

                        </h3>

                        <small>

                            ယာယီရပ်ဆိုင်းထားသော ယာဉ်မောင်းများ

                        </small>

                    </div>

                </div>

            </div>


            {{-- Online --}}
            <div class="col-xl-2 col-md-4 col-sm-6">

                <div class="summary-card summary-online">

                    <div class="summary-icon">

                        <i class="fa-solid fa-signal"></i>

                    </div>

                    <div class="summary-content">

                        <span class="summary-label">

                            လက်ရှိ အွန်လိုင်း

                        </span>

                        <h3 class="summary-number">

                            {{ enToMmNumber($driverSummary['online']) }}

                        </h3>

                        <small>

                            လက်ရှိ အွန်လိုင်းဖြစ်နေသော ယာဉ်မောင်းများ

                        </small>

                    </div>

                </div>

            </div>

        </div>


        {{-- =====================================================
        ALERT
    ====================================================== --}}

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show modern-alert">

                <i class="fa-solid fa-circle-check me-2"></i>

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show modern-alert">

                <i class="fa-solid fa-circle-exclamation me-2"></i>

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- =====================================================
        FILTER
    ====================================================== --}}

        <div class="card modern-card filter-card mb-4">

            <div class="card-body p-4">

                <form method="GET" action="{{ route('admin#driver#list') }}">

                    <div class="row g-3">


                        {{-- Search --}}
                        <div class="col-md-5">

                            <label class="form-label fw-semibold">

                                <i class="fa-solid fa-magnifying-glass text-primary me-1"></i>

                                ရှာဖွေရန်

                            </label>

                            <input type="text" name="search" class="form-control"
                                placeholder="အမည်၊ ဖုန်းနံပါတ်၊ မှတ်ပုံတင်၊ လိုင်စင်..." value="{{ request('search') }}">

                        </div>


                        {{-- Status --}}
                        <div class="col-md-4">

                            <label class="form-label fw-semibold">

                                <i class="fa-solid fa-filter text-primary me-1"></i>

                                အခြေအနေ

                            </label>

                            <select name="status" class="form-select">

                                <option value="">

                                    အခြေအနေအားလုံး

                                </option>

                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>

                                    စောင့်ဆိုင်းနေသည်

                                </option>

                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>

                                    အတည်ပြုပြီး

                                </option>

                                <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>

                                    ပယ်ချထားသည်

                                </option>

                                <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>

                                    ယာယီရပ်ဆိုင်းထားသည်

                                </option>

                            </select>

                        </div>


                        {{-- Filter Button --}}
                        <div class="col-md-3 d-flex align-items-end">

                            <button type="submit" class="btn btn-primary filter-btn w-100">

                                <i class="fa-solid fa-filter me-1"></i>

                                စစ်ထုတ်ရန်

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- =====================================================
        DRIVER TABLE
    ====================================================== --}}

        <div class="card modern-card">

            <div class="card-body p-0">

                <div class="table-responsive">

                    {{-- Driver Table --}}
                    <div class="table-responsive driver-table-wrapper">

                        <table class="table driver-table align-middle mb-0">

                            <thead>
                                <tr>

                                    <th class="px-3 text-center driver-id-col">
                                        #
                                    </th>

                                    <th class="driver-name-col">
                                        ယာဉ်မောင်း
                                    </th>

                                    <th class="driver-phone-col">
                                        ဖုန်းနံပါတ်
                                    </th>

                                    <th class="driver-nrc-col">
                                        မှတ်ပုံတင်အမှတ်
                                    </th>

                                    <th class="driver-license-col">
                                        ယာဉ်မောင်းလိုင်စင်
                                    </th>

                                    <th class="driver-vehicle-col">
                                        ယာဉ်အချက်အလက်
                                    </th>

                                    <th class="driver-status-col text-center">
                                        အခြေအနေ
                                    </th>

                                    <th class="driver-online-col text-center">
                                        အွန်လိုင်းအခြေအနေ
                                    </th>

                                    <th class="driver-action-col text-center">
                                        လုပ်ဆောင်ချက်
                                    </th>

                                </tr>
                            </thead>


                            <tbody>

                                @forelse($drivers as $driver)
                                    <tr>

                                        {{-- ID --}}
                                        <td class="px-3 fw-semibold text-muted text-center">

                                            {{ enToMmNumber($driver->id) }}

                                        </td>


                                        {{-- Driver --}}
                                        <td>

                                            <div class="d-flex align-items-center driver-info">

                                                <div class="driver-avatar me-3 flex-shrink-0">

                                                    {{ strtoupper(substr($driver->name, 0, 1)) }}

                                                </div>

                                                <div class="driver-text">

                                                    <div class="fw-semibold text-nowrap">

                                                        {{ $driver->name }}

                                                    </div>

                                                    <small class="text-muted text-nowrap">

                                                        {{ $driver->email }}

                                                    </small>

                                                </div>

                                            </div>

                                        </td>


                                        {{-- Phone --}}
                                        <td>

                                            <span class="text-nowrap">

                                                <i class="fa-solid fa-phone text-muted me-1"></i>

                                                {{ $driver->phone }}

                                            </span>

                                        </td>


                                        {{-- NRC --}}
                                        <td>

                                            <span class="text-muted text-nowrap">

                                                {{ $driver->nrc }}

                                            </span>

                                        </td>


                                        {{-- License --}}
                                        <td>

                                            <span class="badge bg-light text-dark border text-nowrap">

                                                <i class="fa-solid fa-id-card me-1"></i>

                                                {{ $driver->license_number }}

                                            </span>

                                        </td>


                                        {{-- Vehicle --}}
                                        <td>

                                            <div class="fw-semibold text-nowrap">

                                                <i class="fa-solid fa-car text-primary me-1"></i>

                                                {{ $driver->vehicle_brand }}

                                                {{ $driver->vehicle_model }}

                                            </div>

                                            <small class="text-muted text-nowrap">

                                                {{ $driver->vehicle_type }}

                                            </small>

                                        </td>


                                        {{-- Status --}}
                                        <td class="text-center">

                                            @switch($driver->status)
                                                @case('pending')
                                                    <span class="badge bg-warning text-dark status-badge-custom">

                                                        <i class="fa-solid fa-clock me-1"></i>

                                                        စောင့်ဆိုင်းနေသည်

                                                    </span>
                                                @break

                                                @case('approved')
                                                    <span class="badge bg-success status-badge-custom">

                                                        <i class="fa-solid fa-circle-check me-1"></i>

                                                        အတည်ပြုပြီး

                                                    </span>
                                                @break

                                                @case('rejected')
                                                    <span class="badge bg-danger status-badge-custom">

                                                        <i class="fa-solid fa-circle-xmark me-1"></i>

                                                        ပယ်ချထားသည်

                                                    </span>
                                                @break

                                                @case('suspended')
                                                    <span class="badge bg-secondary status-badge-custom">

                                                        <i class="fa-solid fa-ban me-1"></i>

                                                        ယာယီရပ်ဆိုင်းထားသည်

                                                    </span>
                                                @break
                                            @endswitch

                                        </td>


                                        {{-- Online --}}
                                        <td class="text-center">

                                            @if ($driver->is_online)
                                                <span class="status-badge status-online text-nowrap">

                                                    <span class="status-dot online-dot"></span>

                                                    အွန်လိုင်း

                                                </span>
                                            @else
                                                <span class="status-badge status-offline text-nowrap">

                                                    <span class="status-dot"></span>

                                                    အော့ဖ်လိုင်း

                                                </span>
                                            @endif

                                        </td>


                                        {{-- Action --}}
                                        <td class="text-center">

                                            <div class="driver-actions">

                                                {{-- Pending --}}
                                                @if ($driver->status === 'pending')
                                                    <div class="d-flex gap-1 justify-content-center flex-nowrap">

                                                        {{-- Approve --}}
                                                        <form method="POST"
                                                            action="{{ route('admin#driver#approve', $driver->id) }}">

                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit"
                                                                class="btn btn-sm btn-success text-nowrap"
                                                                onclick="return confirm('ဒီ Driver ကို Approve လုပ်မလား?')">

                                                                <i class="fa-solid fa-check me-1"></i>

                                                                အတည်ပြုရန်

                                                            </button>

                                                        </form>


                                                        {{-- Reject --}}
                                                        <form method="POST"
                                                            action="{{ route('admin#driver#reject', $driver->id) }}">

                                                            @csrf
                                                            @method('PATCH')

                                                            <button type="submit"
                                                                class="btn btn-sm btn-danger text-nowrap"
                                                                onclick="return confirm('ဒီ Driver ကို Reject လုပ်မလား?')">

                                                                <i class="fa-solid fa-xmark me-1"></i>

                                                                ပယ်ချရန်

                                                            </button>

                                                        </form>

                                                    </div>


                                                    {{-- Rejected --}}
                                                @elseif($driver->status === 'rejected')
                                                    <form method="POST"
                                                        action="{{ route('admin#driver#approve', $driver->id) }}">

                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="btn btn-sm btn-success text-nowrap"
                                                            onclick="return confirm('ဒီ Rejected Driver ကို ပြန် Approve လုပ်မလား?')">

                                                            <i class="fa-solid fa-rotate-right me-1"></i>

                                                            တစ်ဖန်အတည်ပြုမည်

                                                        </button>

                                                    </form>


                                                    {{-- Approved --}}
                                                @elseif($driver->status === 'approved')
                                                    <form method="POST"
                                                        action="{{ route('admin#driver#suspend', $driver->id) }}">

                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="btn btn-sm btn-warning text-nowrap"
                                                            onclick="return confirm('ဒီ Driver ကို Suspend လုပ်မလား?')">

                                                            <i class="fa-solid fa-ban me-1"></i>

                                                            ယာယီရပ်ဆိုင်းရန်

                                                        </button>

                                                    </form>


                                                    {{-- Suspended --}}
                                                @elseif($driver->status === 'suspended')
                                                    <form method="POST"
                                                        action="{{ route('admin#driver#unsuspend', $driver->id) }}">

                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="btn btn-sm btn-primary text-nowrap"
                                                            onclick="return confirm('ဒီ Driver ကို ပြန်လည်အသုံးပြုခွင့်ပေးမလား?')">

                                                            <i class="fa-solid fa-unlock me-1"></i>

                                                            ပြန်ဖွင့်ရန်

                                                        </button>

                                                    </form>
                                                @endif

                                            </div>

                                        </td>

                                    </tr>


                                    @empty

                                        <tr>

                                            <td colspan="9" class="text-center">

                                                <div class="empty-state">

                                                    <div class="empty-icon mb-3">

                                                        <i class="fa-solid fa-users-slash"></i>

                                                    </div>

                                                    <h6 class="fw-bold text-dark">

                                                        ယာဉ်မောင်း မရှိသေးပါ

                                                    </h6>

                                                    <p class="text-muted mb-0">

                                                        လက်ရှိရှာဖွေမှုအရ ယာဉ်မောင်း မတွေ့ပါ။

                                                    </p>

                                                </div>

                                            </td>

                                        </tr>
                                    @endforelse

                                </tbody>

                            </table>

                        </div>




                    </div>


                    {{-- =================================================
            PAGINATION
        ================================================== --}}

                    @if ($drivers->hasPages())
                        <div class="card-footer bg-white border-0 py-3">

                            {{ $drivers->links() }}

                        </div>
                    @endif

                </div>

            </div>
        @endsection
