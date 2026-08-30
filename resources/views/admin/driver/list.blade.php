@extends('admin.layout.main')

@section('css')
<style>
    /* =========================================================
    DRIVER MANAGEMENT
    ========================================================= */

    .driver-management-page {
        background: #f7faf8;
    }


    /* =========================================================
    PAGE HEADER
    ========================================================= */

    .driver-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 14px;
    }

    .header-icon {
        width: 52px;
        height: 52px;
        border-radius: 15px;

        display: flex;
        align-items: center;
        justify-content: center;

        background: linear-gradient(135deg, #198754, #43b581);
        color: #fff;

        font-size: 21px;

        box-shadow: 0 8px 20px rgba(25, 135, 84, .18);
    }

    .page-title {
        margin: 0;
        font-size: 23px;
        font-weight: 800;
        color: #1f2937;
    }

    .page-subtitle {
        margin: 3px 0 0;
        font-size: 14px;
        color: #7a8793;
    }


    /* =========================================================
    SUMMARY CARDS
    ========================================================= */

    .summary-card {
        position: relative;

        min-height: 120px;

        padding: 20px;

        border-radius: 18px;

        display: flex;
        align-items: center;

        gap: 14px;

        background: #fff;

        border: 1px solid #edf1ee;

        box-shadow: 0 6px 22px rgba(26, 53, 39, .055);

        overflow: hidden;

        transition: .25s ease;
    }

    .summary-card::after {
        content: "";

        position: absolute;

        width: 75px;
        height: 75px;

        border-radius: 50%;

        right: -30px;
        bottom: -35px;

        background: currentColor;

        opacity: .05;
    }

    .summary-card:hover {
        transform: translateY(-3px);

        box-shadow: 0 12px 28px rgba(26, 53, 39, .09);
    }

    .summary-icon {
        width: 47px;
        height: 47px;

        flex-shrink: 0;

        display: flex;
        align-items: center;
        justify-content: center;

        border-radius: 14px;

        font-size: 18px;
    }

    .summary-content {
        min-width: 0;
    }

    .summary-label {
        display: block;

        font-size: 12px;
        font-weight: 700;

        color: #6b7280;

        margin-bottom: 3px;
    }

    .summary-number {
        margin: 0;

        font-size: 25px;
        font-weight: 800;

        color: #1f2937;

        line-height: 1.2;
    }

    .summary-content small {
        display: block;

        margin-top: 3px;

        font-size: 11px;
        color: #8a949d;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }


    /* Summary Colors */

    .summary-total {
        color: #198754;
    }

    .summary-total .summary-icon {
        background: #e9f7ef;
        color: #198754;
    }

    .summary-pending {
        color: #f59e0b;
    }

    .summary-pending .summary-icon {
        background: #fff7df;
        color: #f59e0b;
    }

    .summary-approved {
        color: #198754;
    }

    .summary-approved .summary-icon {
        background: #e9f7ef;
        color: #198754;
    }

    .summary-rejected {
        color: #dc3545;
    }

    .summary-rejected .summary-icon {
        background: #fdecec;
        color: #dc3545;
    }

    .summary-suspended {
        color: #6b7280;
    }

    .summary-suspended .summary-icon {
        background: #f0f2f4;
        color: #6b7280;
    }

    .summary-online {
        color: #0d9488;
    }

    .summary-online .summary-icon {
        background: #e7f8f5;
        color: #0d9488;
    }


    /* =========================================================
    ALERT
    ========================================================= */

    .modern-alert {
        border: none;

        border-radius: 13px;

        padding: 13px 17px;

        font-size: 14px;

        box-shadow: 0 5px 18px rgba(0, 0, 0, .04);
    }


    /* =========================================================
    FILTER
    ========================================================= */

    .modern-filter-card {
        border: 1px solid #edf1ee;
        border-radius: 18px;

        background: #fff;

        box-shadow: 0 6px 22px rgba(26, 53, 39, .045);
    }

    .modern-filter-card .card-body {
        padding: 22px;
    }

    .filter-label {
        display: block;

        margin-bottom: 8px;

        font-size: 13px;
        font-weight: 700;

        color: #374151;
    }

    .filter-label i {
        color: #198754;
        margin-right: 5px;
    }

    .search-input-wrapper {
        position: relative;
    }

    .search-input-wrapper > i {
        position: absolute;

        left: 14px;
        top: 50%;

        transform: translateY(-50%);

        color: #9aa4ad;

        font-size: 14px;

        z-index: 2;
    }

    .search-input-wrapper .form-control {
        padding-left: 40px;
    }

    .modern-filter-card .form-control,
    .modern-select {
        height: 45px;

        border-radius: 11px;

        border: 1px solid #dfe7e2;

        font-size: 13px;

        box-shadow: none;
    }

    .modern-filter-card .form-control:focus,
    .modern-select:focus {
        border-color: #198754;

        box-shadow: 0 0 0 3px rgba(25, 135, 84, .09);
    }

    .filter-submit {
        height: 45px;

        border-radius: 11px;

        background: #198754;

        border: none;

        color: #fff;

        font-size: 14px;
        font-weight: 700;

        transition: .2s ease;
    }

    .filter-submit:hover {
        background: #157347;

        color: #fff;

        transform: translateY(-1px);
    }


    /* =========================================================
    DRIVER GRID
    ========================================================= */

    .driver-grid {
        display: grid;

        grid-template-columns:
            repeat(auto-fill, minmax(390px, 1fr));

        gap: 20px;
    }


    /* =========================================================
    DRIVER CARD
    ========================================================= */

    .driver-card {
        background: #fff;

        border: 1px solid #e8eee9;

        border-radius: 20px;

        overflow: hidden;

        box-shadow:
            0 7px 25px rgba(28, 50, 38, .055);

        transition: .25s ease;
    }

    .driver-card:hover {
        transform: translateY(-4px);

        border-color: #d8e8dd;

        box-shadow:
            0 14px 34px rgba(28, 50, 38, .09);
    }


    /* =========================================================
    CARD TOP
    ========================================================= */

    .driver-card-top {
        padding: 20px;

        display: flex;

        align-items: flex-start;
        justify-content: space-between;

        gap: 12px;
    }

    .driver-profile {
        display: flex;

        align-items: center;

        gap: 13px;

        min-width: 0;
    }

    .driver-avatar {
        width: 58px;
        height: 58px;

        flex-shrink: 0;

        border-radius: 17px;

        overflow: hidden;

        background: #edf7f0;

        border: 3px solid #edf7f0;
    }

    .driver-avatar img {
        width: 100%;
        height: 100%;

        object-fit: cover;
    }

    .avatar-placeholder {
        width: 100%;
        height: 100%;

        display: flex;

        align-items: center;
        justify-content: center;

        color: #198754;

        font-size: 22px;
    }

    .driver-name-section {
        min-width: 0;
    }

    .driver-name-section h5 {
        margin: 0;

        color: #202a25;

        font-size: 16px;
        font-weight: 800;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .driver-name-section > span {
        display: block;

        margin-top: 3px;

        color: #8a949d;

        font-size: 11px;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;

        max-width: 190px;
    }

    .driver-id-badge {
        display: inline-flex;

        align-items: center;

        gap: 3px;

        margin-top: 6px;

        padding: 3px 8px;

        border-radius: 7px;

        background: #f3f6f4;

        color: #75817a;

        font-size: 10px;
        font-weight: 700;
    }


    /* =========================================================
    ONLINE STATUS
    ========================================================= */

    .online-badge {
        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding: 6px 10px;

        border-radius: 30px;

        font-size: 10px;
        font-weight: 700;

        white-space: nowrap;
    }

    .online-badge.online {
        color: #138a54;
        background: #eaf8f0;
    }

    .online-badge.offline {
        color: #8a949d;
        background: #f1f3f4;
    }

    .status-dot {
        width: 7px;
        height: 7px;

        border-radius: 50%;

        background: currentColor;
    }

    .online .status-dot {
        box-shadow: 0 0 0 4px rgba(25, 135, 84, .10);
    }


    /* =========================================================
    DRIVER STATUS
    ========================================================= */

    .driver-status-section {
        display: grid;

        grid-template-columns: 1fr 1fr;

        gap: 10px;

        padding: 0 20px 17px;
    }

    .status-item {
        min-width: 0;

        padding: 11px;

        border-radius: 12px;

        background: #f8faf9;

        border: 1px solid #eef2ef;
    }

    .status-label {
        display: block;

        margin-bottom: 6px;

        font-size: 10px;
        font-weight: 700;

        color: #89938d;
    }

    .status-badge {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        max-width: 100%;

        padding: 5px 8px;

        border-radius: 7px;

        font-size: 10px;
        font-weight: 700;

        white-space: nowrap;
    }

    .status-pending {
        color: #b77900;
        background: #fff5d9;
    }

    .status-approved {
        color: #16834f;
        background: #e7f7ee;
    }

    .status-rejected {
        color: #c73443;
        background: #fdecef;
    }

    .status-suspended {
        color: #626b73;
        background: #eef0f2;
    }


    /* Payment Status */

    .payment-approved {
        color: #087f75;
        background: #e5f7f4;
    }

    .payment-pending {
        color: #b77900;
        background: #fff5d9;
    }

    .payment-rejected {
        color: #c73443;
        background: #fdecef;
    }

    .payment-none {
        color: #7b858d;
        background: #eef1f2;
    }


    /* =========================================================
    DRIVER INFORMATION
    ========================================================= */

    .driver-information {
        display: grid;

        grid-template-columns: 1fr 1fr;

        border-top: 1px solid #eef2ef;

        border-bottom: 1px solid #eef2ef;
    }

    .driver-info-item {
        min-width: 0;

        display: flex;

        align-items: center;

        gap: 10px;

        padding: 13px 18px;

        border-bottom: 1px solid #f0f3f1;
    }

    .driver-info-item:nth-child(odd) {
        border-right: 1px solid #eef2ef;
    }

    .driver-info-item:nth-child(3),
    .driver-info-item:nth-child(4) {
        border-bottom: none;
    }

    .info-icon {
        width: 34px;
        height: 34px;

        flex-shrink: 0;

        border-radius: 10px;

        display: flex;

        align-items: center;
        justify-content: center;

        font-size: 13px;
    }

    .info-icon.phone {
        color: #198754;
        background: #eaf7ef;
    }

    .info-icon.nrc {
        color: #6366f1;
        background: #eeedff;
    }

    .info-icon.license {
        color: #d97706;
        background: #fff3df;
    }

    .info-icon.vehicle {
        color: #0d9488;
        background: #e5f7f4;
    }

    .info-content {
        min-width: 0;
    }

    .info-content span {
        display: block;

        font-size: 9px;

        color: #929c96;

        margin-bottom: 2px;
    }

    .info-content strong {
        display: block;

        color: #37423c;

        font-size: 11px;
        font-weight: 700;

        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .info-content small {
        display: block;

        margin-top: 1px;

        font-size: 9px;

        color: #8d9791;
    }


    /* =========================================================
    PAYMENT ACCOUNT
    ========================================================= */

    .payment-account-box {
        margin: 15px 18px;

        padding: 14px;

        border-radius: 14px;

        background:
            linear-gradient(
                135deg,
                #f5fbf7,
                #f8fcfa
            );

        border: 1px solid #dfeee4;
    }

    .payment-header {
        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 10px;
    }

    .payment-heading {
        display: flex;

        align-items: center;

        gap: 9px;
    }

    .payment-icon {
        width: 36px;
        height: 36px;

        border-radius: 10px;

        display: flex;

        align-items: center;
        justify-content: center;

        background: #dff3e7;

        color: #198754;

        font-size: 14px;
    }

    .payment-heading strong {
        display: block;

        color: #344139;

        font-size: 12px;
        font-weight: 800;
    }

    .payment-heading small {
        display: block;

        color: #8b958f;

        font-size: 9px;

        margin-top: 1px;
    }


    /* Payment confirmation labels */

    .payment-confirmed,
    .payment-waiting,
    .payment-denied {
        display: inline-flex;

        align-items: center;

        gap: 4px;

        padding: 5px 8px;

        border-radius: 7px;

        font-size: 9px;
        font-weight: 800;
    }

    .payment-confirmed {
        background: #e4f7ec;
        color: #16834f;
    }

    .payment-waiting {
        background: #fff4d7;
        color: #ad7400;
    }

    .payment-denied {
        background: #fdebed;
        color: #c73443;
    }


    /* Payment details */

    .payment-details {
        display: grid;

        grid-template-columns: 1fr 1.2fr;

        gap: 10px;

        margin-top: 12px;

        padding-top: 11px;

        border-top: 1px dashed #d8e7dc;
    }

    .payment-method span,
    .payment-number span {
        display: block;

        font-size: 9px;

        color: #8b958f;

        margin-bottom: 3px;
    }

    .payment-method strong,
    .payment-number strong {
        display: block;

        font-size: 11px;

        color: #344139;

        font-weight: 800;
    }

    .payment-number strong {
        letter-spacing: .4px;
    }


    /* Empty Payment */

    .payment-empty {
        display: flex;

        align-items: center;
        justify-content: center;

        gap: 7px;

        margin-top: 11px;
        padding-top: 11px;

        border-top: 1px dashed #d8e7dc;

        color: #9aa39d;

        font-size: 10px;
    }

    .payment-empty i {
        font-size: 14px;
    }


    /* =========================================================
    FOOTER
    ========================================================= */

    .driver-card-footer {
        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 10px;

        padding: 14px 18px;

        background: #fbfcfb;
    }

    .driver-reference {
        display: inline-flex;

        align-items: center;

        gap: 5px;

        color: #8a9490;

        font-size: 9px;
        font-weight: 700;
    }

    .driver-reference i {
        color: #198754;
    }


    .driver-actions {
        display: flex;

        align-items: center;

        gap: 7px;
    }

    .driver-actions form {
        margin: 0;
    }

    .action-btn {
        border: none;

        border-radius: 9px;

        padding: 7px 10px;

        font-size: 10px;
        font-weight: 700;

        display: inline-flex;

        align-items: center;

        gap: 5px;

        transition: .2s ease;
    }

    .action-btn:hover {
        transform: translateY(-1px);
    }

    .action-btn.approve {
        background: #e4f7ec;
        color: #16834f;
    }

    .action-btn.approve:hover {
        background: #198754;
        color: #fff;
    }

    .action-btn.reject {
        background: #fdebed;
        color: #c73443;
    }

    .action-btn.reject:hover {
        background: #dc3545;
        color: #fff;
    }

    .action-btn.suspend {
        background: #fff3dc;
        color: #b77900;
    }

    .action-btn.suspend:hover {
        background: #f59e0b;
        color: #fff;
    }

    .action-btn.activate {
        background: #e4f7ec;
        color: #16834f;
    }

    .action-btn.activate:hover {
        background: #198754;
        color: #fff;
    }


    /* =========================================================
    EMPTY STATE
    ========================================================= */

    .driver-empty-state {
        grid-column: 1 / -1;

        text-align: center;

        padding: 70px 20px;

        background: #fff;

        border: 1px dashed #dce5df;

        border-radius: 18px;
    }

    .empty-icon {
        width: 65px;
        height: 65px;

        margin: 0 auto 15px;

        display: flex;

        align-items: center;
        justify-content: center;

        border-radius: 18px;

        background: #edf7f0;

        color: #198754;

        font-size: 25px;
    }

    .driver-empty-state h5 {
        margin-bottom: 5px;

        color: #37423c;

        font-size: 15px;
        font-weight: 800;
    }

    .driver-empty-state p {
        margin: 0;

        color: #929c96;

        font-size: 12px;
    }


    /* =========================================================
    PAGINATION
    ========================================================= */

    .driver-pagination {
        display: flex;

        justify-content: center;

        margin-top: 25px;
    }

    .driver-pagination .pagination {
        margin: 0;
    }

    .driver-pagination .page-link {
        border: none;

        margin: 0 3px;

        border-radius: 9px;

        color: #5f6b64;

        font-size: 12px;
    }

    .driver-pagination .page-item.active .page-link {
        background: #198754;
        color: #fff;
    }


    /* =========================================================
    RESPONSIVE
    ========================================================= */

    @media (max-width: 1199px) {

        .driver-grid {
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
        }

        .summary-card {
            min-height: 112px;
        }

    }


    @media (max-width: 767px) {

        .driver-grid {
            grid-template-columns: 1fr;
        }

        .driver-card {
            border-radius: 17px;
        }

        .driver-card-top {
            padding: 17px;
        }

        .driver-status-section {
            padding: 0 17px 15px;
        }

        .driver-information {
            grid-template-columns: 1fr;
        }

        .driver-info-item {
            border-right: none !important;
            border-bottom: 1px solid #eef2ef !important;
        }

        .driver-info-item:last-child {
            border-bottom: none !important;
        }

        .payment-account-box {
            margin: 13px 15px;
        }

        .driver-card-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .driver-actions {
            width: 100%;
        }

        .driver-actions form {
            flex: 1;
        }

        .action-btn {
            width: 100%;
            justify-content: center;
        }

    }


    @media (max-width: 575px) {

        .page-title {
            font-size: 19px;
        }

        .header-icon {
            width: 45px;
            height: 45px;
            border-radius: 13px;
        }

        .driver-status-section {
            grid-template-columns: 1fr;
        }

        .payment-details {
            grid-template-columns: 1fr;
        }

        .driver-card-top {
            align-items: flex-start;
        }

        .online-badge {
            font-size: 9px;
            padding: 5px 8px;
        }

        .driver-avatar {
            width: 52px;
            height: 52px;
        }

    }

/* =========================================================
   PAYMENT ACTIONS
========================================================= */

.payment-actions {
    margin-top: 12px;

    padding-top: 12px;

    border-top: 1px dashed #d8e7dc;

    display: flex;

    align-items: center;
    justify-content: space-between;

    gap: 10px;
}

.payment-action-label {
    display: flex;

    align-items: center;

    gap: 6px;

    color: #7c8881;

    font-size: 10px;
    font-weight: 700;
}

.payment-action-label i {
    color: #198754;

    font-size: 12px;
}

.payment-action-buttons {
    display: flex;

    align-items: center;

    gap: 6px;
}

.payment-action-buttons form {
    margin: 0;
}

.payment-action-btn {
    border: none;

    padding: 7px 10px;

    border-radius: 8px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 5px;

    font-size: 10px;
    font-weight: 700;

    transition: .2s ease;
}

.payment-action-btn:hover {
    transform: translateY(-1px);
}

.payment-action-btn.approve {
    color: #16834f;

    background: #e4f7ec;
}

.payment-action-btn.approve:hover {
    color: #fff;

    background: #198754;
}

.payment-action-btn.reject {
    color: #c73443;

    background: #fdebed;
}

.payment-action-btn.reject:hover {
    color: #fff;

    background: #dc3545;
}


/* =========================================================
   PAYMENT STATUS - NONE
========================================================= */

.payment-none {
    display: inline-flex;

    align-items: center;

    gap: 5px;

    padding: 5px 8px;

    border-radius: 7px;

    color: #7b858d;

    background: #eef1f2;

    font-size: 9px;
    font-weight: 800;
}


/* =========================================================
   PAYMENT APPROVED MESSAGE
========================================================= */

.payment-approved-message,
.payment-rejected-message {
    margin-top: 11px;

    padding-top: 10px;

    border-top: 1px dashed #d8e7dc;

    display: flex;

    align-items: center;

    gap: 7px;

    font-size: 9px;
    font-weight: 600;
}

.payment-approved-message {
    color: #16834f;
}

.payment-approved-message i {
    font-size: 12px;
}

.payment-rejected-message {
    color: #c73443;
}

.payment-rejected-message i {
    font-size: 12px;
}


/* =========================================================
   EMPTY PAYMENT
========================================================= */

.payment-empty {
    margin-top: 11px;

    padding-top: 11px;

    border-top: 1px dashed #d8e7dc;

    display: flex;

    align-items: center;

    gap: 10px;
}

.payment-empty-icon {
    width: 34px;
    height: 34px;

    flex-shrink: 0;

    border-radius: 10px;

    display: flex;

    align-items: center;
    justify-content: center;

    background: #eef1f2;

    color: #8d9791;

    font-size: 13px;
}

.payment-empty strong {
    display: block;

    color: #727d76;

    font-size: 10px;

    margin-bottom: 2px;
}

.payment-empty span {
    display: block;

    color: #9aa39d;

    font-size: 9px;
}


/* =========================================================
   MOBILE PAYMENT ACTION
========================================================= */

@media (max-width: 575px) {

    .payment-actions {
        align-items: stretch;

        flex-direction: column;
    }

    .payment-action-buttons {
        width: 100%;
    }

    .payment-action-buttons form {
        flex: 1;
    }

    .payment-action-btn {
        width: 100%;
    }

}
</style>
@endsection
@section('content')

<div class="container-fluid py-4 driver-management-page">

    {{-- =====================================================
        PAGE HEADER
    ====================================================== --}}
    <div class="driver-page-header mb-4">

        <div class="header-left">

            <div class="header-icon">
                <i class="fa-solid fa-id-card"></i>
            </div>

            <div>
                <h4 class="page-title">
                    Driver Management
                </h4>

                <p class="page-subtitle">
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
                        {{ enToMmNumber($driverSummary['approved']) }}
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
                        ယာယီရပ်ဆိုင်း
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
        ALERTS
    ====================================================== --}}

    @if (session('success'))

        <div class="alert alert-success alert-dismissible fade show modern-alert">

            <i class="fa-solid fa-circle-check me-2"></i>

            {{ session('success') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    @if (session('error'))

        <div class="alert alert-danger alert-dismissible fade show modern-alert">

            <i class="fa-solid fa-circle-exclamation me-2"></i>

            {{ session('error') }}

            <button type="button"
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif


    {{-- =====================================================
        FILTER
    ====================================================== --}}

    <div class="card modern-filter-card mb-4">

        <div class="card-body">

            <form method="GET"
                action="{{ route('admin#driver#list') }}">

                <div class="row g-3">

                    {{-- Search --}}
                    <div class="col-lg-5">

                        <label class="filter-label">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            ရှာဖွေရန်

                        </label>

                        <div class="search-input-wrapper">

                            <i class="fa-solid fa-search"></i>

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="အမည်၊ ဖုန်းနံပါတ်၊ မှတ်ပုံတင်၊ လိုင်စင်..."
                                value="{{ request('search') }}">

                        </div>

                    </div>


                    {{-- Status --}}
                    <div class="col-lg-4">

                        <label class="filter-label">

                            <i class="fa-solid fa-filter"></i>

                            အခြေအနေ

                        </label>

                        <select name="status"
                            class="form-select modern-select">

                            <option value="">
                                အခြေအနေအားလုံး
                            </option>

                            <option value="pending"
                                {{ request('status') == 'pending' ? 'selected' : '' }}>
                                စောင့်ဆိုင်းနေသည်
                            </option>

                            <option value="approved"
                                {{ request('status') == 'approved' ? 'selected' : '' }}>
                                အတည်ပြုပြီး
                            </option>

                            <option value="rejected"
                                {{ request('status') == 'rejected' ? 'selected' : '' }}>
                                ပယ်ချထားသည်
                            </option>

                            <option value="suspended"
                                {{ request('status') == 'suspended' ? 'selected' : '' }}>
                                ယာယီရပ်ဆိုင်းထားသည်
                            </option>

                        </select>

                    </div>


                    {{-- Button --}}
                    <div class="col-lg-3 d-flex align-items-end">

                        <button type="submit"
                            class="btn filter-submit w-100">

                            <i class="fa-solid fa-filter me-2"></i>

                            စစ်ထုတ်ရန်

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>


    {{-- =====================================================
        DRIVER CARDS
    ====================================================== --}}

    <div class="driver-grid">

        @forelse($drivers as $driver)

            <div class="driver-card">

                {{-- =================================================
                    CARD TOP
                ================================================== --}}
                <div class="driver-card-top">

                    <div class="driver-profile">

                        <div class="driver-avatar">

                            @if ($driver->profile)

                                <img
                                    src="{{ asset('DriverImages/' . $driver->profile) }}"
                                    alt="{{ $driver->name }}">

                            @else

                                <div class="avatar-placeholder">

                                    <i class="fa-solid fa-user"></i>

                                </div>

                            @endif

                        </div>


                        <div class="driver-name-section">

                            <h5>
                                {{ $driver->name }}
                            </h5>

                            <span>
                                {{ $driver->email }}
                            </span>

                            <div class="driver-id-badge">

                                <i class="fa-solid fa-hashtag"></i>

                                {{ enToMmNumber($driver->id) }}

                            </div>

                        </div>

                    </div>


                    {{-- Online --}}
                    @if ($driver->is_online)

                        <span class="online-badge online">

                            <span class="status-dot"></span>

                            အွန်လိုင်း

                        </span>

                    @else

                        <span class="online-badge offline">

                            <span class="status-dot"></span>

                            အော့ဖ်လိုင်း

                        </span>

                    @endif

                </div>


                {{-- =================================================
                    STATUS SECTION
                ================================================== --}}
                <div class="driver-status-section">

                    {{-- Driver Status --}}
                    <div class="status-item">

                        <span class="status-label">
                            Driver Status
                        </span>

                        @switch($driver->status)

                            @case('pending')

                                <span class="status-badge status-pending">

                                    <i class="fa-solid fa-clock"></i>

                                    စောင့်ဆိုင်းနေသည်

                                </span>

                            @break

                            @case('approved')

                                <span class="status-badge status-approved">

                                    <i class="fa-solid fa-circle-check"></i>

                                    အတည်ပြုပြီး

                                </span>

                            @break

                            @case('rejected')

                                <span class="status-badge status-rejected">

                                    <i class="fa-solid fa-circle-xmark"></i>

                                    ပယ်ချထားသည်

                                </span>

                            @break

                            @case('suspended')

                                <span class="status-badge status-suspended">

                                    <i class="fa-solid fa-ban"></i>

                                    ယာယီရပ်ဆိုင်း

                                </span>

                            @break

                        @endswitch

                    </div>


                    {{-- Payment Method Status --}}
                    <div class="status-item">

                        <span class="status-label">
                            Payment Method
                        </span>

                        {{-- @if ($driver->payment_method_status === 'Approved')

                            <span class="status-badge payment-approved">

                                <i class="fa-solid fa-circle-check"></i>

                                အတည်ပြုပြီး

                            </span>

                        @elseif($driver->payment_method_status === 'Pending')

                            <span class="status-badge payment-pending">

                                <i class="fa-solid fa-hourglass-half"></i>

                                စစ်ဆေးရန်လို

                            </span>

                        @elseif($driver->payment_method_status === 'Rejected')

                            <span class="status-badge payment-rejected">

                                <i class="fa-solid fa-circle-xmark"></i>

                                ပယ်ချထားသည်

                            </span>

                        @else

                            <span class="status-badge payment-none">

                                <i class="fa-solid fa-minus"></i>

                                မရှိသေးပါ

                            </span>

                        @endif --}}

                    </div>

                </div>


                {{-- =================================================
                    DRIVER INFORMATION
                ================================================== --}}
                <div class="driver-information">

                    {{-- Phone --}}
                    <div class="driver-info-item">

                        <div class="info-icon phone">
                            <i class="fa-solid fa-phone"></i>
                        </div>

                        <div class="info-content">

                            <span>ဖုန်းနံပါတ်</span>

                            <strong>
                                {{ enToMmNumber($driver->phone) }}
                            </strong>

                        </div>

                    </div>


                    {{-- NRC --}}
                    <div class="driver-info-item">

                        <div class="info-icon nrc">
                            <i class="fa-solid fa-id-card"></i>
                        </div>

                        <div class="info-content">

                            <span>မှတ်ပုံတင်အမှတ်</span>

                            <strong>
                                {{ $driver->nrc }}
                            </strong>

                        </div>

                    </div>


                    {{-- License --}}
                    <div class="driver-info-item">

                        <div class="info-icon license">
                            <i class="fa-solid fa-address-card"></i>
                        </div>

                        <div class="info-content">

                            <span>ယာဉ်မောင်းလိုင်စင်</span>

                            <strong>
                                {{ $driver->license_number }}
                            </strong>

                        </div>

                    </div>


                    {{-- Vehicle --}}
                    <div class="driver-info-item">

                        <div class="info-icon vehicle">
                            <i class="fa-solid fa-truck"></i>
                        </div>

                        <div class="info-content">

                            <span>ယာဉ်အချက်အလက်</span>

                            <strong>

                                {{ $driver->vehicle_brand }}
                                {{ $driver->vehicle_model }}

                            </strong>

                            <small>
                                {{ $driver->vehicle_type }}
                            </small>

                        </div>

                    </div>

                </div>


                {{-- =================================================
                    PAYMENT ACCOUNT
                ================================================== --}}

<div class="payment-account-box">

    {{-- =====================================================
        PAYMENT HEADER
    ====================================================== --}}
    <div class="payment-header">

        <div class="payment-heading">

            <div class="payment-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>

            <div>

                <strong>
                    ငွေပေးချေမှုအကောင့်
                </strong>

                <small>
                    Payment Account
                </small>

            </div>

        </div>


        {{-- Payment Status --}}
        @if ($driver->payment_method_status === 'Approved')

            <span class="payment-confirmed">

                <i class="fa-solid fa-circle-check"></i>

                Confirmed

            </span>

        @elseif ($driver->payment_method_status === 'Pending')

            <span class="payment-waiting">

                <i class="fa-solid fa-clock"></i>

                Pending

            </span>

        @elseif ($driver->payment_method_status === 'Rejected')

            <span class="payment-denied">

                <i class="fa-solid fa-circle-xmark"></i>

                Rejected

            </span>

        @else

            <span class="payment-none">

                <i class="fa-solid fa-minus-circle"></i>

                မရှိသေးပါ

            </span>

        @endif

    </div>


    {{-- =====================================================
        PAYMENT DETAILS
    ====================================================== --}}
    @if (!empty($driver->payment_method_type))

        <div class="payment-details">

            {{-- Payment Method --}}
            <div class="payment-method">

                <span>
                    Payment Method
                </span>

                <strong>
                    {{ $driver->payment_method_type }}
                </strong>

            </div>


            {{-- Account Number --}}
            <div class="payment-number">

                <span>
                    Account Number
                </span>

                <strong>
                    {{ $driver->payment_account_number }}
                </strong>

            </div>

        </div>


        {{-- =================================================
            ADMIN PAYMENT ACTION
        ================================================== --}}
        @if (
            $driver->payment_method_status === 'Pending' &&
            !empty($driver->payment_method_id)
        )

            <div class="payment-actions">

                <div class="payment-action-label">

                    <i class="fa-solid fa-shield-halved"></i>

                    <span>
                        Admin စစ်ဆေးရန်
                    </span>

                </div>


                <div class="payment-action-buttons">

                    {{-- Approve --}}
                    <form method="POST"
                        action="{{ route(
                            'admin#driver#payment#approve',
                            $driver->payment_method_id
                        ) }}">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                            class="payment-action-btn approve"
                            onclick="return confirm('ဒီ Payment Method ကို အတည်ပြုမလား?')">

                            <i class="fa-solid fa-check"></i>

                            အတည်ပြုရန်

                        </button>

                    </form>


                    {{-- Reject --}}
                    <form method="POST"
                        action="{{ route(
                            'admin#driver#payment#reject',
                            $driver->payment_method_id
                        ) }}">

                        @csrf
                        @method('PATCH')

                        <button type="submit"
                            class="payment-action-btn reject"
                            onclick="return confirm('ဒီ Payment Method ကို ပယ်ချမလား?')">

                            <i class="fa-solid fa-xmark"></i>

                            ပယ်ချရန်

                        </button>

                    </form>

                </div>

            </div>

        @elseif ($driver->payment_method_status === 'Approved')

            {{-- Approved Message --}}
            <div class="payment-approved-message">

                <i class="fa-solid fa-circle-check"></i>

                <span>
                    ငွေပေးချေမှုအကောင့်ကို Admin မှ အတည်ပြုပြီးပါပြီ။
                </span>

            </div>

        @elseif ($driver->payment_method_status === 'Rejected')

            {{-- Rejected Message --}}
            <div class="payment-rejected-message">

                <i class="fa-solid fa-circle-exclamation"></i>

                <span>
                    ငွေပေးချေမှုအကောင့်ကို Admin မှ ပယ်ချထားပါသည်။
                </span>

            </div>

        @endif


    @else

        {{-- =================================================
            NO PAYMENT METHOD
        ================================================== --}}
        <div class="payment-empty">

            <div class="payment-empty-icon">

                <i class="fa-regular fa-credit-card"></i>

            </div>

            <div>

                <strong>
                    Payment Method မရှိသေးပါ
                </strong>

                <span>
                    Driver မှ ငွေပေးချေမှုအကောင့် ထည့်သွင်းထားခြင်းမရှိသေးပါ။
                </span>

            </div>

        </div>

    @endif

</div>



                {{-- =================================================
                    ACTIONS
                ================================================== --}}
                <div class="driver-card-footer">

                    <span class="driver-reference">

                        <i class="fa-solid fa-fingerprint"></i>

                        Driver #{{ enToMmNumber($driver->id) }}

                    </span>


                    <div class="driver-actions">

                        {{-- Pending --}}
                        @if ($driver->status === 'pending')

                            <form method="POST"
                                action="{{ route('admin#driver#approve', $driver->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="action-btn approve"
                                    onclick="return confirm('ဒီ Driver ကို Approve လုပ်မလား?')">

                                    <i class="fa-solid fa-check"></i>

                                    အတည်ပြုရန်

                                </button>

                            </form>


                            <form method="POST"
                                action="{{ route('admin#driver#reject', $driver->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="action-btn reject"
                                    onclick="return confirm('ဒီ Driver ကို Reject လုပ်မလား?')">

                                    <i class="fa-solid fa-xmark"></i>

                                    ပယ်ချရန်

                                </button>

                            </form>


                        {{-- Rejected --}}
                        @elseif($driver->status === 'rejected')

                            <form method="POST"
                                action="{{ route('admin#driver#approve', $driver->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="action-btn approve"
                                    onclick="return confirm('ဒီ Rejected Driver ကို ပြန် Approve လုပ်မလား?')">

                                    <i class="fa-solid fa-rotate-right"></i>

                                    ပြန်အတည်ပြုမည်

                                </button>

                            </form>


                        {{-- Approved --}}
                        @elseif($driver->status === 'approved')

                            <form method="POST"
                                action="{{ route('admin#driver#suspend', $driver->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="action-btn suspend"
                                    onclick="return confirm('ဒီ Driver ကို Suspend လုပ်မလား?')">

                                    <i class="fa-solid fa-ban"></i>

                                    ယာယီရပ်ဆိုင်းရန်

                                </button>

                            </form>


                        {{-- Suspended --}}
                        @elseif($driver->status === 'suspended')

                            <form method="POST"
                                action="{{ route('admin#driver#unsuspend', $driver->id) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="action-btn activate"
                                    onclick="return confirm('ဒီ Driver ကို ပြန်လည်အသုံးပြုခွင့်ပေးမလား?')">

                                    <i class="fa-solid fa-unlock"></i>

                                    ပြန်ဖွင့်ရန်

                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            </div>

        @empty

            <div class="driver-empty-state">

                <div class="empty-icon">

                    <i class="fa-solid fa-users-slash"></i>

                </div>

                <h5>
                    ယာဉ်မောင်း မရှိသေးပါ
                </h5>

                <p>
                    လက်ရှိရှာဖွေမှုအရ ယာဉ်မောင်း မတွေ့ပါ။
                </p>

            </div>

        @endforelse

    </div>


    {{-- =====================================================
        PAGINATION
    ====================================================== --}}
    @if ($drivers->hasPages())

        <div class="driver-pagination">

            {{ $drivers->links() }}

        </div>

    @endif

</div>

@endsection
