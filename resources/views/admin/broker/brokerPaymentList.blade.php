@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ကုမ္ပဏီမှ ငွေပေးချေထားမှုစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('broker#buyerOrderList', [$user_id, $broker_id]) }}">ဝယ်ယူသူအော်ဒါစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('broker#invoiceList', [$user_id, $broker_id, $buyer_order_id]) }}">ငွေတောင်းခံလွှာစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">ကုမ္ပဏီမှ ငွေပေးချေထားမှုစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-payment-section">

            {{-- =====================================================
         PAGE HEADER
    ====================================================== --}}
            <div class="payment-page-header">

                <div class="payment-title-wrapper">

                    <div class="payment-title-icon">
                        <i class="ti ti-cash"></i>
                    </div>

                    <div>
                        <h4 class="mb-1">
                            ကုမ္ပဏီ ငွေပေးချေထားမှုစာရင်း
                        </h4>

                        <p class="mb-0">
                            ကုမ္ပဏီဘက်မှ အဝယ်ဒိုင်ထံသို့
                            ပေးချေထားသော ငွေပေးချေမှုများကို
                            ကြည့်ရှုနိုင်ပါသည်။
                        </p>
                    </div>

                </div>

            </div>


            {{-- =====================================================
         PAYMENT SUMMARY
    ====================================================== --}}
            <div class="row g-4 mb-4">

                {{-- Invoice Total --}}
                <div class="col-12 col-md-4">

                    <div class="payment-summary-card invoice-total-card">

                        <div class="summary-icon">
                            <i class="ti ti-file-invoice"></i>
                        </div>

                        <div class="summary-content">

                            <div class="summary-label">
                                Invoice စုစုပေါင်း
                            </div>

                            <div class="summary-value">
                                {{ $invoiceTotalMm }}
                                <span>ကျပ်</span>
                            </div>

                        </div>

                    </div>

                </div>


                {{-- Total Paid --}}
                <div class="col-12 col-md-4">

                    <div class="payment-summary-card total-paid-card">

                        <div class="summary-icon">
                            <i class="ti ti-circle-check"></i>
                        </div>

                        <div class="summary-content">

                            <div class="summary-label">
                                စုစုပေါင်းပေးပြီးငွေ
                            </div>

                            <div class="summary-value">
                                {{ $totalPaidMm }}
                                <span>ကျပ်</span>
                            </div>

                        </div>

                    </div>

                </div>


                {{-- Remaining --}}
                <div class="col-12 col-md-4">

                    <div class="payment-summary-card remaining-card">

                        <div class="summary-icon">
                            <i class="ti ti-wallet"></i>
                        </div>

                        <div class="summary-content">

                            <div class="summary-label">
                                ကျန်ရှိငွေ
                            </div>

                            <div class="summary-value">
                                {{ $remainAmountMm }}
                                <span>ကျပ်</span>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =====================================================
         PAYMENT LIST
    ====================================================== --}}
            <div class="row g-4">

                @forelse ($brokerPaymentList as $index => $item)
                    <div class="col-12 col-lg-6">

                        <div class="payment-history-card">

                            {{-- ================================
                     CARD HEADER
                ================================= --}}

                            <div class="payment-card-top">

                                <div class="payment-method-wrapper">

                                    <div class="payment-method-icon">
                                        <i class="ti ti-credit-card-pay"></i>
                                    </div>

                                    <div>

                                        <div class="payment-label">
                                            ငွေပေးချေမှုနည်းလမ်း
                                        </div>

                                        <div class="payment-method-name">
                                            {{ $item->method_type ?? '-' }}
                                        </div>

                                    </div>

                                </div>

                                <div class="payment-number">
                                    #{{ $index + 1 }}
                                </div>

                            </div>


                            {{-- ================================
                     AMOUNT
                ================================= --}}

                            <div class="payment-amount-area">

                                <div class="payment-amount-label">
                                    ပေးချေထားသောငွေ
                                </div>

                                <div class="payment-amount">

                                    {{ $item->amount ?? '0' }}

                                    <span>
                                        ကျပ်
                                    </span>

                                </div>

                            </div>


                            {{-- ================================
                     INFORMATION
                ================================= --}}

                            <div class="payment-info-grid">

                                {{-- Buyer --}}
                                <div class="payment-info-box">

                                    <div class="payment-info-icon buyer-color">
                                        <i class="ti ti-building-store"></i>
                                    </div>

                                    <div>

                                        <div class="payment-info-label">
                                            ကုမ္ပဏီ
                                        </div>

                                        <div class="payment-info-value">
                                            {{ $item->business_name ?? '-' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- Crop --}}
                                <div class="payment-info-box">

                                    <div class="payment-info-icon crop-color">
                                        <i class="ti ti-plant"></i>
                                    </div>

                                    <div>

                                        <div class="payment-info-label">
                                            သီးနှံ
                                        </div>

                                        <div class="payment-info-value">
                                            {{ $item->crop_name ?? '-' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- Account Name --}}
                                <div class="payment-info-box">

                                    <div class="payment-info-icon account-color">
                                        <i class="ti ti-user"></i>
                                    </div>

                                    <div>

                                        <div class="payment-info-label">
                                            Account အမည်
                                        </div>

                                        <div class="payment-info-value">
                                            {{ $item->account_name ?? '-' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- Account Number --}}
                                <div class="payment-info-box">

                                    <div class="payment-info-icon number-color">
                                        <i class="ti ti-credit-card"></i>
                                    </div>

                                    <div>

                                        <div class="payment-info-label">
                                            Account Number
                                        </div>

                                        <div class="payment-info-value">
                                            {{ $item->account_number ?? '-' }}
                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- ================================
                     PAID DATE
                ================================= --}}

                            <div class="payment-date">

                                <div>

                                    <i class="ti ti-calendar-check"></i>

                                    <span>
                                        ပေးချေသည့်ရက်
                                    </span>

                                </div>

                                <strong>
                                    {{ $item->paid_at ?? '-' }}
                                </strong>

                            </div>


                            {{-- ================================
                     RECEIPT IMAGE
                ================================= --}}

                            <div class="receipt-section">

                                <div class="receipt-title">

                                    <div>
                                        <i class="ti ti-photo"></i>
                                        ငွေပေးချေပြေစာ
                                    </div>

                                    <span>
                                        ပုံကိုနှိပ်၍ ကြည့်ရန်
                                    </span>

                                </div>


                                @if ($item->receipt_image)
                                    <div class="receipt-image-wrapper">

                                        <img src="{{ asset('ReceiptImage/' . $item->receipt_image) }}"
                                            alt="Payment Receipt" class="receipt-thumbnail js-receipt-image">

                                        <div class="receipt-overlay">

                                            <i class="ti ti-zoom-in"></i>

                                            <span>
                                                ပုံကြီးကြည့်ရန်
                                            </span>

                                        </div>

                                    </div>
                                @else
                                    <div class="no-receipt">

                                        <i class="ti ti-photo-off"></i>

                                        <span>
                                            Receipt ပုံ မရှိပါ
                                        </span>

                                    </div>
                                @endif

                            </div>


                            {{-- ================================
                     FOOTER
                ================================= --}}

                            <div class="payment-card-footer">

                                <span>
                                    <i class="ti ti-shield-check"></i>
                                    Payment မှတ်တမ်း
                                </span>

                                <span class="verified-badge">
                                    <i class="ti ti-check"></i>
                                    Verified
                                </span>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-12">

                        <div class="payment-empty">

                            <div class="empty-icon">
                                <i class="ti ti-wallet-off"></i>
                            </div>

                            <h5>
                                ငွေပေးချေထားမှု မရှိသေးပါ
                            </h5>

                            <p>
                                ဒီ Invoice အတွက် ကုမ္ပဏီဘက်မှ
                                ငွေပေးချေထားသော မှတ်တမ်း မရှိသေးပါ။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>

    </div>
@endsection

@section('ReceiptImg')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =====================================================
            // RECEIPT IMAGE CLICK
            // =====================================================

            document.addEventListener('click', function(event) {

                const image = event.target.closest('.js-receipt-image');

                if (!image) {
                    return;
                }

                openReceiptViewer(image.src);

            });


            // =====================================================
            // OPEN IMAGE VIEWER
            // =====================================================

            function openReceiptViewer(imageSrc) {

                // Prevent duplicate viewer
                const oldViewer =
                    document.querySelector('.receipt-image-viewer');

                if (oldViewer) {
                    oldViewer.remove();
                }


                // Create viewer
                const viewer =
                    document.createElement('div');

                viewer.className =
                    'receipt-image-viewer';


                // Viewer HTML
                viewer.innerHTML = `

            <div class="receipt-viewer-backdrop"></div>

            <div class="receipt-viewer-content">

                <button
                    type="button"
                    class="receipt-viewer-close"
                    aria-label="Close">

                    <i class="ti ti-x"></i>

                </button>

                <img
                    src="${imageSrc}"
                    alt="Payment Receipt"
                    class="receipt-viewer-image"
                >

            </div>

        `;


                // Add to body
                document.body.appendChild(viewer);


                // Prevent scrolling
                document.body.style.overflow = 'hidden';


                // =================================================
                // CLOSE BUTTON
                // =================================================

                const closeButton =
                    viewer.querySelector(
                        '.receipt-viewer-close'
                    );


                closeButton.addEventListener(
                    'click',
                    function() {

                        closeReceiptViewer(viewer);

                    }
                );


                // =================================================
                // BACKDROP CLICK
                // =================================================

                const backdrop =
                    viewer.querySelector(
                        '.receipt-viewer-backdrop'
                    );


                backdrop.addEventListener(
                    'click',
                    function() {

                        closeReceiptViewer(viewer);

                    }
                );


                // =================================================
                // IMAGE CLICK
                // Don't close when clicking image
                // =================================================

                const largeImage =
                    viewer.querySelector(
                        '.receipt-viewer-image'
                    );


                largeImage.addEventListener(
                    'click',
                    function(event) {

                        event.stopPropagation();

                    }
                );


                // =================================================
                // ESC KEY
                // =================================================

                function escHandler(event) {

                    if (event.key === 'Escape') {

                        closeReceiptViewer(viewer);

                        document.removeEventListener(
                            'keydown',
                            escHandler
                        );

                    }

                }


                document.addEventListener(
                    'keydown',
                    escHandler
                );


                // Save handler for cleanup
                viewer._escHandler = escHandler;

            }


            // =====================================================
            // CLOSE VIEWER
            // =====================================================

            function closeReceiptViewer(viewer) {

                if (!viewer) {
                    return;
                }


                viewer.classList.add(
                    'receipt-closing'
                );


                // Remove ESC listener
                if (viewer._escHandler) {

                    document.removeEventListener(
                        'keydown',
                        viewer._escHandler
                    );

                }


                // Restore body scroll
                document.body.style.overflow = '';


                // Remove after animation
                setTimeout(function() {

                    if (viewer && viewer.parentNode) {

                        viewer.parentNode.removeChild(
                            viewer
                        );

                    }

                }, 250);

            }

        });
    </script>
@endsection
