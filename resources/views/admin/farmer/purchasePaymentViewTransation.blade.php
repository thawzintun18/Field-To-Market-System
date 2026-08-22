@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">အ၀ယ်ဒိုင်၏ ငွေပေးချေထားမှုစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#farmList', $user_id) }}">စိုက်ခင်းမြေစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#purchaseRequestList', [$farmer_id, $user_id]) }}">ဝယ်ယူတောင်းဆိုမှုစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#purchaseList', [$farmer_id, $purchase_request_id, $user_id]) }}">ဝယ်ယူမှုစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">အ၀ယ်ဒိုင်၏ ငွေပေးချေထားမှုစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- ==========================================
             PAYMENT SUMMARY
        ========================================== -->

        <div class="payment-summary mb-4">

            <div class="row g-3">

                <!-- Total Amount -->
                <div class="col-12 col-md-4">

                    <div class="summary-box total-box">

                        <div class="summary-icon">
                            <i class="ti ti-wallet"></i>
                        </div>

                        <div class="summary-content">

                            <span class="summary-label">
                                စုစုပေါင်းပေးချေရမည့်ငွေ
                            </span>

                            <h3>
                                {{ $totalAmountMM }}
                            </h3>

                            <span class="summary-unit">
                                ကျပ်
                            </span>

                        </div>

                    </div>

                </div>


                <!-- Total Paid -->
                <div class="col-12 col-md-4">

                    <div class="summary-box paid-box">

                        <div class="summary-icon">
                            <i class="ti ti-circle-check"></i>
                        </div>

                        <div class="summary-content">

                            <span class="summary-label">
                                ပေးချေပြီးငွေ
                            </span>

                            <h3>
                                {{ $totalPaidMM }}
                            </h3>

                            <span class="summary-unit">
                                ကျပ်
                            </span>

                        </div>

                    </div>

                </div>


                <!-- Remaining -->
                <div class="col-12 col-md-4">

                    <div class="summary-box remaining-box">

                        <div class="summary-icon">
                            <i class="ti ti-clock-dollar"></i>
                        </div>

                        <div class="summary-content">

                            <span class="summary-label">
                                ကျန်ရှိနေသောငွေ
                            </span>

                            <h3>
                                {{ $remainingAmountMM }}
                            </h3>

                            <span class="summary-unit">
                                ကျပ်
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        <!-- ==========================================
             PAYMENT LIST
        ========================================== -->

        <div class="payment-list-wrapper">

            <div class="row g-4">

                @forelse ($paymentList as $item)
                    <div class="col-12 col-md-6">

                        <div class="payment-card">

                            <!-- Card Header -->
                            <div class="payment-card-header">

                                <div class="payment-person">

                                    <div class="person-avatar">
                                        <i class="ti ti-user"></i>
                                    </div>

                                    <div>

                                        <h5 class="mb-1">
                                            {{ $item->farmer_name }}
                                        </h5>

                                        <span>
                                            {{ $item->crop_name }}
                                        </span>

                                    </div>

                                </div>


                                <!-- Status -->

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
                                @else
                                    <span class="payment-status status-other">
                                        {{ $item->status }}
                                    </span>
                                @endif

                            </div>


                            <!-- Payment Amount -->
                            <div class="payment-amount-section">

                                <div>

                                    <span class="amount-label">
                                        ပေးချေထားသောငွေ
                                    </span>

                                    <h2>
                                        {{ $item->paid_amountMM }}
                                        <small>ကျပ်</small>
                                    </h2>

                                </div>

                                <div class="amount-icon">
                                    <i class="ti ti-cash"></i>
                                </div>

                            </div>


                            <!-- Payment Information -->

                            <div class="payment-info-grid">

                                <!-- Station -->
                                <div class="payment-info-item">

                                    <span>
                                        <i class="ti ti-building-store"></i>
                                        အဝယ်ဒိုင်
                                    </span>

                                    <strong>
                                        {{ $item->station_name }}
                                    </strong>

                                </div>


                                <!-- Farm Size -->
                                <div class="payment-info-item">

                                    <span>
                                        <i class="ti ti-map"></i>
                                        လယ်ယာအကျယ်အဝန်း
                                    </span>

                                    <strong>
                                        {{ $item->farm_size_acre }} ဧက
                                    </strong>

                                </div>


                                <!-- Payment Method -->
                                <div class="payment-info-item">

                                    <span>
                                        <i class="ti ti-credit-card"></i>
                                        ငွေပေးချေမှုနည်းလမ်း
                                    </span>

                                    <strong>
                                        {{ $item->method_type }}
                                    </strong>

                                </div>


                                <!-- Payment Date -->
                                <div class="payment-info-item">

                                    <span>
                                        <i class="ti ti-calendar"></i>
                                        ငွေပေးချေသည့်ရက်
                                    </span>

                                    <strong>
                                        {{ $item->payment_date }}
                                    </strong>

                                </div>


                                <!-- Sender Name -->
                                <div class="payment-info-item">

                                    <span>
                                        <i class="ti ti-user-dollar"></i>
                                        ငွေပေးသူ
                                    </span>

                                    <strong>
                                        {{ $item->sender_name }}
                                    </strong>

                                </div>


                                <!-- Account Number -->
                                <div class="payment-info-item">

                                    <span>
                                        <i class="ti ti-credit-card-pay"></i>
                                        အကောင့်နံပါတ်
                                    </span>

                                    <strong>
                                        {{ $item->sender_account_number }}
                                    </strong>

                                </div>

                            </div>


                            <!-- Receipt -->

                            @if ($item->payment_image)
                                <div class="receipt-section">

                                    <div class="receipt-title">

                                        <span>
                                            <i class="ti ti-photo"></i>
                                            ငွေပေးချေမှုအထောက်အထား
                                        </span>

                                        <small>
                                            ပုံကိုနှိပ်၍ ကြည့်ရှုနိုင်ပါသည်
                                        </small>

                                    </div>


                                    <div class="receipt-thumbnail-wrapper">

                                        <img src="{{ asset('FarmerReceiptImg/' . $item->payment_image) }}"
                                            class="receipt-thumbnail js-payment-image" alt="Payment Receipt">

                                        {{-- <div class="image-overlay">

                                            <i class="ti ti-zoom-in"></i>

                                            <span>
                                                ပုံကြီးကြည့်ရန်
                                            </span>

                                        </div> --}}

                                    </div>

                                </div>
                            @else
                                <div class="no-receipt">

                                    <i class="ti ti-photo-off"></i>

                                    <span>
                                        ငွေပေးချေမှုအထောက်အထားပုံ မရှိပါ
                                    </span>

                                </div>
                            @endif

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="empty-payment">

                            <div class="empty-icon">
                                <i class="ti ti-wallet-off"></i>
                            </div>

                            <h5>
                                ငွေပေးချေမှုမှတ်တမ်း မရှိသေးပါ
                            </h5>

                            <p>
                                အဝယ်ဒိုင်မှ တောင်သူထံ ငွေပေးချေထားသော
                                မှတ်တမ်းများ မတွေ့ရှိပါ။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>



        <!-- ==========================================
             IMAGE VIEWER
        ========================================== -->

        <div class="payment-image-viewer" id="paymentImageViewer">

            <button type="button" class="image-viewer-close" id="imageViewerClose">
                <i class="ti ti-x"></i>
            </button>

            <div class="image-viewer-content">

                <img src="" id="largePaymentImage" alt="Payment Image">

            </div>

        </div>

    </div>
@endsection

@section('ReceiptImg')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const imageViewer =
                document.getElementById('paymentImageViewer');

            const largePaymentImage =
                document.getElementById('largePaymentImage');

            const closeButton =
                document.getElementById('imageViewerClose');

            const paymentImages =
                document.querySelectorAll('.js-payment-image');


            // ==========================================
            // Open Image
            // ==========================================

            paymentImages.forEach(function(image) {

                image.addEventListener('click', function() {

                    const imageSrc = this.getAttribute('src');

                    largePaymentImage.src = imageSrc;

                    imageViewer.classList.add('active');

                    // Prevent body scrolling
                    document.body.style.overflow = 'hidden';

                });

            });


            // ==========================================
            // Close Image
            // ==========================================

            function closeImageViewer() {

                imageViewer.classList.remove('active');

                largePaymentImage.src = '';

                document.body.style.overflow = '';

            }


            // Close button
            closeButton.addEventListener(
                'click',
                closeImageViewer
            );


            // ==========================================
            // Click Outside Image
            // ==========================================

            imageViewer.addEventListener(
                'click',
                function(event) {

                    if (
                        event.target === imageViewer
                    ) {
                        closeImageViewer();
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
                        imageViewer.classList.contains('active')
                    ) {

                        closeImageViewer();

                    }

                }
            );

        });
    </script>
@endsection
