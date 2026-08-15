@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">တောင်သူသို့ ငွေပေးချေထားမှုစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('broker#purchaseList', [$user_id, $broker_id]) }}">ဝယ်ယူပြီးသောသီးနှံစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">တောင်သူသို့ ငွေပေးချေထားမှုစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- =====================================================
                 PAYMENT SUMMARY NAVBAR
            ===================================================== -->

        <div class="admin-payment-navbar mb-4">

            <div class="row g-3">

                <!-- Total Amount -->
                <div class="col-12 col-md-4">

                    <div class="payment-summary-card summary-total">

                        <div class="summary-decoration"></div>

                        <div class="summary-icon">
                            <i class="ti ti-wallet"></i>
                        </div>

                        <div class="summary-details">

                            <span class="summary-title">
                                စုစုပေါင်းပေးချေရမည့်ငွေ
                            </span>

                            <div class="summary-value">
                                {{ $totalAmountMM }}
                                <small>ကျပ်</small>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- Total Paid -->
                <div class="col-12 col-md-4">

                    <div class="payment-summary-card summary-paid">

                        <div class="summary-decoration"></div>

                        <div class="summary-icon">
                            <i class="ti ti-cash"></i>
                        </div>

                        <div class="summary-details">

                            <span class="summary-title">
                                ပေးချေပြီးငွေ
                            </span>

                            <div class="summary-value">
                                {{ $totalPaidMM }}
                                <small>ကျပ်</small>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- Remaining -->
                <div class="col-12 col-md-4">

                    <div class="payment-summary-card summary-remaining">

                        <div class="summary-decoration"></div>

                        <div class="summary-icon">
                            <i class="ti ti-clock-dollar"></i>
                        </div>

                        <div class="summary-details">

                            <span class="summary-title">
                                ကျန်ရှိနေသောငွေ
                            </span>

                            <div class="summary-value">
                                {{ $remainingAmountMM }}
                                <small>ကျပ်</small>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- =====================================================
                 PAYMENT LIST
            ===================================================== -->

        <div class="admin-payment-section">

            <div class="row g-4">

                @forelse ($paymentList as $item)
                    <div class="col-12 col-md-6">

                        <div class="admin-payment-card">

                            <!-- ==================================
                                     CARD HEADER
                                =================================== -->

                            <div class="payment-header">

                                <div class="farmer-profile">

                                    <div class="farmer-avatar">
                                        <i class="ti ti-user"></i>
                                    </div>

                                    <div class="farmer-info">

                                        <h5>
                                            {{ $item->farmer_name }}
                                        </h5>

                                        <span>
                                            {{ $item->crop_name }}
                                        </span>

                                    </div>

                                </div>


                                <!-- STATUS -->

                                @if ($item->status == 'partial')
                                    <span class="payment-status status-partial">

                                        <i class="ti ti-clock"></i>

                                        တစ်စိတ်တစ်ပိုင်းပေးချေပြီး

                                    </span>
                                @elseif ($item->status == 'complete')
                                    <span class="payment-status status-complete">

                                        <i class="ti ti-circle-check"></i>

                                        အပြည့်အဝပေးချေပြီး

                                    </span>
                                @endif

                            </div>



                            <!-- ==================================
                                     PAYMENT AMOUNT
                                =================================== -->

                            <div class="paid-amount-box">

                                <div>

                                    <span class="amount-label">
                                        ငွေပေးချေထားသည့်ပမာဏ
                                    </span>

                                    <h2>
                                        {{ $item->paid_amountMM }}

                                        <small>
                                            ကျပ်
                                        </small>
                                    </h2>

                                </div>


                                <div class="amount-symbol">

                                    <i class="ti ti-cash-banknote"></i>

                                </div>

                            </div>



                            <!-- ==================================
                                     PAYMENT INFORMATION
                                =================================== -->

                            <div class="payment-details">

                                <!-- Buying Station -->

                                <div class="detail-box">

                                    <div class="detail-icon station-icon">
                                        <i class="ti ti-building-store"></i>
                                    </div>

                                    <div class="detail-content">

                                        <span>
                                            အဝယ်ဒိုင်
                                        </span>

                                        <strong class=" py-2">
                                            {{ $item->station_name }}
                                        </strong>

                                    </div>

                                </div>



                                <!-- Crop -->

                                <div class="detail-box">

                                    <div class="detail-icon crop-icon">
                                        <i class="ti ti-plant"></i>
                                    </div>

                                    <div class="detail-content">

                                        <span>
                                            သီးနှံ
                                        </span>

                                        <strong class=" py-2">
                                            {{ $item->crop_name }}
                                        </strong>

                                    </div>

                                </div>



                                <!-- Farm Size -->

                                <div class="detail-box">

                                    <div class="detail-icon farm-icon">
                                        <i class="ti ti-map"></i>
                                    </div>

                                    <div class="detail-content">

                                        <span>
                                            လယ်ယာအကျယ်အဝန်း
                                        </span>

                                        <strong class=" py-2">
                                            {{ $item->farm_size_acre }}
                                            ဧက
                                        </strong>

                                    </div>

                                </div>



                                <!-- Payment Method -->

                                <div class="detail-box">

                                    <div class="detail-icon method-icon">
                                        <i class="ti ti-credit-card"></i>
                                    </div>

                                    <div class="detail-content">

                                        <span>
                                            ငွေပေးချေမှုနည်းလမ်း
                                        </span>

                                        <strong class=" py-2">
                                            {{ $item->method_type }}
                                        </strong>

                                    </div>

                                </div>



                                <!-- Sender -->

                                <div class="detail-box">

                                    <div class="detail-icon sender-icon">
                                        <i class="ti ti-user-dollar"></i>
                                    </div>

                                    <div class="detail-content">

                                        <span>
                                            ငွေပေးချေသူအကောင့်အမည်
                                        </span>

                                        <strong class=" py-2">
                                            {{ $item->sender_name }}
                                        </strong>

                                    </div>

                                </div>



                                <!-- Account -->

                                <div class="detail-box">

                                    <div class="detail-icon account-icon">
                                        <i class="ti ti-credit-card-pay"></i>
                                    </div>

                                    <div class="detail-content">

                                        <span>
                                            ငွေပေးချေသူအကောင့်နံပါတ်
                                        </span>

                                        <strong class=" py-2">
                                            {{ $item->sender_account_number }}
                                        </strong>

                                    </div>

                                </div>



                                <!-- Payment Date -->

                                <div class="detail-box">

                                    <div class="detail-icon date-icon">
                                        <i class="ti ti-calendar"></i>
                                    </div>

                                    <div class="detail-content">

                                        <span>
                                            ငွေပေးချေသည့်ရက်
                                        </span>

                                        <strong class=" py-2">
                                            {{ $item->payment_date }}
                                        </strong>

                                    </div>

                                </div>

                            </div>



                            <!-- ==================================
                                     PAYMENT RECEIPT
                                =================================== -->

                            <div class="receipt-container">

                                <div class="receipt-header">

                                    <div>

                                        <i class="ti ti-receipt"></i>

                                        <span>
                                            ငွေပေးချေမှုအထောက်အထား
                                        </span>

                                    </div>

                                    <small>
                                        ပုံကိုနှိပ်၍ကြည့်ရန်
                                    </small>

                                </div>


                                @if ($item->payment_image)
                                    <div class="receipt-image-wrapper js-payment-image-wrapper">

                                        <img src="{{ asset('FarmerReceiptImg/' . $item->payment_image) }}"
                                            class="receipt-image js-payment-image" alt="Payment Receipt">

                                        {{-- <div class="receipt-hover">

                                            <div class="receipt-view-icon">

                                                <i class="ti ti-zoom-in"></i>

                                            </div>

                                            <span>
                                                ပုံကြီးကြည့်ရန်
                                            </span>

                                        </div> --}}

                                    </div>
                                @else
                                    <div class="receipt-empty">

                                        <i class="ti ti-photo-off"></i>

                                        <span>
                                            အထောက်အထားပုံ မရှိပါ
                                        </span>

                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="payment-empty">

                            <div class="empty-circle">

                                <i class="ti ti-wallet-off"></i>

                            </div>

                            <h5>
                                ငွေပေးချေမှုမှတ်တမ်း မရှိသေးပါ
                            </h5>

                            <p>
                                အဝယ်ဒိုင်မှ Farmer သို့ ပေးချေထားသော
                                Payment မှတ်တမ်းများ မရှိသေးပါ။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>



        <!-- =====================================================
                 FULL IMAGE VIEWER
            ===================================================== -->

        <div class="payment-image-modal" id="paymentImageModal">

            <button type="button" class="payment-modal-close" id="paymentModalClose" aria-label="Close">

                <i class="ti ti-x"></i>

            </button>


            <div class="payment-modal-content">

                <img src="" id="paymentLargeImage" alt="Payment Receipt">

            </div>

        </div>
    </div>
@endsection

@section('ReceiptImg')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==========================================
            // Elements
            // ==========================================

            const imageModal =
                document.getElementById('paymentImageModal');

            const largeImage =
                document.getElementById('paymentLargeImage');

            const closeButton =
                document.getElementById('paymentModalClose');

            const paymentImages =
                document.querySelectorAll('.js-payment-image');


            // ==========================================
            // Open Image
            // ==========================================

            paymentImages.forEach(function(image) {

                image.addEventListener('click', function(event) {

                    event.stopPropagation();

                    const imageSrc =
                        this.getAttribute('src');

                    largeImage.src = imageSrc;

                    imageModal.classList.add('active');

                    // Prevent page scrolling
                    document.body.style.overflow = 'hidden';

                });

            });


            // ==========================================
            // Close Function
            // ==========================================

            function closePaymentImage() {

                imageModal.classList.remove('active');

                largeImage.src = '';

                document.body.style.overflow = '';

            }


            // ==========================================
            // Cross Button
            // ==========================================

            closeButton.addEventListener(
                'click',
                function() {

                    closePaymentImage();

                }
            );


            // ==========================================
            // Click Outside Image
            // ==========================================

            imageModal.addEventListener(
                'click',
                function(event) {

                    if (
                        event.target === imageModal
                    ) {

                        closePaymentImage();

                    }

                }
            );


            // ==========================================
            // ESC Key
            // ==========================================

            document.addEventListener(
                'keydown',
                function(event) {

                    if (
                        event.key === 'Escape' &&
                        imageModal.classList.contains('active')
                    ) {

                        closePaymentImage();

                    }

                }
            );

        });
    </script>
@endsection
