@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">အ၀ယ်ဒိုင်၏ ငွေပေးချေထားမှုများ</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer_purchase#list') }}">ရောင်းချပြီးသောသီးနှံစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer-purchase#detail', $purchase_id) }}">ရေအ၀ယ်ဒိုင်၏ ငွေပေးချေထားမှုများ</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer_purchase#list') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="payment-history-page">

            {{-- =====================================================
        PAYMENT SUMMARY NAVBAR
    ====================================================== --}}

            <div class="payment-summary-nav">

                {{-- Total Amount --}}
                <div class="payment-summary-card total-card">

                    <div class="summary-icon">
                        <i class="fa-solid fa-file-invoice-dollar"></i>
                    </div>

                    <div class="summary-content">

                        <span>
                            စုစုပေါင်းပေးရန်ငွေ
                        </span>

                        <h4>
                            {{ $totalAmountMM }} ကျပ်
                        </h4>

                    </div>

                </div>


                {{-- Total Paid --}}
                <div class="payment-summary-card paid-card">

                    <div class="summary-icon">
                        <i class="fa-solid fa-money-bill-transfer"></i>
                    </div>

                    <div class="summary-content">

                        <span>
                            စုစုပေါင်းပေးချေပြီးငွေ
                        </span>

                        <h4>
                            {{ $totalPaidMM }} ကျပ်
                        </h4>

                    </div>

                </div>


                {{-- Remaining --}}
                <div class="payment-summary-card remaining-card">

                    <div class="summary-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <div class="summary-content">

                        <span>
                            ကျန်ရှိငွေ
                        </span>

                        <h4>
                            {{ $remainingAmountMM }} ကျပ်
                        </h4>

                    </div>

                </div>

            </div>


            {{-- =====================================================
        SECTION TITLE
    ====================================================== --}}

            <div class="payment-history-heading">

                <div>
                    <span class="history-subtitle">
                        PAYMENT HISTORY
                    </span>

                    <h3>
                        ငွေပေးချေထားမှုမှတ်တမ်း
                    </h3>
                </div>

                <div class="payment-total-count">
                    {{ $paymentList->count() }} ကြိမ်
                </div>

            </div>


            {{-- =====================================================
        PAYMENT CARDS
    ====================================================== --}}

            <div class="row g-4">

                @forelse ($paymentList as $item)
                    <div class="col-12 col-md-6 col-xl-4">

                        <div class="farmer-payment-card">


                            {{-- ================================
                        CARD HEADER
                    ================================= --}}

                            <div class="payment-card-header">

                                <div class="payment-index">
                                    #{{ $loop->iteration }}
                                </div>


                                @if ($item->status == 'success')
                                    <span class="payment-status success">
                                        <i class="fa-solid fa-circle-check"></i>
                                        အောင်မြင်
                                    </span>
                                @elseif ($item->status == 'pending')
                                    <span class="payment-status pending">
                                        <i class="fa-solid fa-clock"></i>
                                        စောင့်ဆိုင်းနေသည်
                                    </span>
                                @elseif ($item->status == 'rejected')
                                    <span class="payment-status rejected">
                                        <i class="fa-solid fa-circle-xmark"></i>
                                        ပယ်ချထားသည်
                                    </span>
                                @else
                                    <span class="payment-status">
                                        {{ $item->status }}
                                    </span>
                                @endif

                            </div>


                            {{-- ================================
                        PAID AMOUNT
                    ================================= --}}

                            <div class="paid-amount-box">

                                <div class="amount-icon">
                                    <i class="fa-solid fa-coins"></i>
                                </div>

                                <div>

                                    <small>
                                        ငွေပေးချေလိုက်သည့်ပမာဏ
                                    </small>

                                    <h2>
                                        {{ $item->paid_amountMM }}
                                        <small>ကျပ်</small>
                                    </h2>

                                </div>

                            </div>


                            {{-- ================================
                        PAYMENT INFORMATION
                    ================================= --}}

                            <div class="payment-information">


                                {{-- Sender Name --}}
                                <div class="payment-info-item">

                                    <div class="info-icon sender">
                                        <i class="fa-solid fa-user"></i>
                                    </div>

                                    <div class="info-text">

                                        <small>
                                            ငွေပေးပို့သူ
                                        </small>

                                        <strong>
                                            {{ $item->sender_name }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Account Number --}}
                                <div class="payment-info-item">

                                    <div class="info-icon account">
                                        <i class="fa-solid fa-building-columns"></i>
                                    </div>

                                    <div class="info-text">

                                        <small>
                                            အကောင့်နံပါတ်
                                        </small>

                                        <strong>
                                            {{ $item->sender_account_number }}
                                        </strong>

                                    </div>

                                </div>


                                {{-- Payment Date --}}
                                <div class="payment-info-item">

                                    <div class="info-icon date">
                                        <i class="fa-regular fa-calendar-days"></i>
                                    </div>

                                    <div class="info-text">

                                        <small>
                                            ငွေပေးချေသည့်ရက်
                                        </small>

                                        <strong>
                                            {{ $item->payment_date }}
                                        </strong>

                                    </div>

                                </div>

                            </div>


                            {{-- ================================
                        RECEIPT IMAGE
                    ================================= --}}

                            <div class="receipt-section">

                                <div class="receipt-header">

                                    <span>
                                        <i class="fa-solid fa-receipt"></i>
                                        ငွေလွှဲပြေစာ
                                    </span>

                                    <small>
                                        ပုံကြီးကြည့်ရန်
                                    </small>

                                </div>

                                <div class="receipt-thumbnail-wrapper">

                                    <img src="{{ asset('FarmerReceiptImg/' . $item->payment_image) }}"
                                        class="js-payment-image payment-thumbnail" alt="Payment Receipt">

                                </div>

                            </div>


                            {{-- ================================
                        CARD FOOTER
                    ================================= --}}

                            <div class="payment-card-footer">

                                <span>
                                    ပေးချေထားသောငွေ
                                </span>

                                <strong>
                                    {{ $item->paid_amountMM }} ကျပ်
                                </strong>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="payment-empty">

                            <div class="empty-icon">
                                <i class="fa-solid fa-money-bill-wave"></i>
                            </div>

                            <h5>
                                ငွေပေးချေထားမှု မရှိသေးပါ
                            </h5>

                            <p>
                                အဝယ်ဒိုင်ဘက်မှ ငွေပေးချေထားမှုများ
                                မတွေ့ရှိပါ။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>


        {{-- =====================================================
    RECEIPT IMAGE MODAL
====================================================== --}}

        <div id="paymentImageModal" class="payment-image-modal">

            <button type="button" class="payment-modal-close" id="paymentModalClose">

                <i class="fa-solid fa-xmark"></i>

            </button>

            <div class="payment-modal-content">

                <img id="paymentImagePreview" src="" alt="Payment Receipt">

            </div>

        </div>


    </div>

    </div>
@endsection

@section('JS-content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const paymentImages =
                document.querySelectorAll('.js-payment-image');

            const modal =
                document.getElementById('paymentImageModal');

            const previewImage =
                document.getElementById('paymentImagePreview');

            const closeButton =
                document.getElementById('paymentModalClose');


            // =========================================
            // Check Elements
            // =========================================

            console.log("Payment Images:", paymentImages.length);
            console.log("Modal:", modal);
            console.log("Preview:", previewImage);
            console.log("Close Button:", closeButton);


            // =========================================
            // Open Image
            // =========================================

            paymentImages.forEach(function(image) {

                image.addEventListener('click', function() {

                    console.log("Image Clicked");

                    previewImage.src = this.src;

                    modal.style.display = 'flex';

                    document.body.style.overflow = 'hidden';

                });

            });


            // =========================================
            // Close Button
            // =========================================

            closeButton.addEventListener('click', function() {

                closePaymentImage();

            });


            // =========================================
            // Click Outside Image
            // =========================================

            modal.addEventListener('click', function(event) {

                if (event.target === modal) {

                    closePaymentImage();

                }

            });


            // =========================================
            // ESC
            // =========================================

            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    closePaymentImage();

                }

            });


            // =========================================
            // Close Function
            // =========================================

            function closePaymentImage() {

                modal.style.display = 'none';

                previewImage.src = '';

                document.body.style.overflow = '';

            }

        });
    </script>
@endsection
