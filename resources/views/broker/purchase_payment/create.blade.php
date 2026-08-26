@extends('broker.layout.main')

@section('content')
    <div class="container">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">

            <h3 class="mb-0">
                ငွေပေးချေမှုလုပ်ဆောင်ရန်
            </h3>

            <nav aria-label="breadcrumb">
                <ol class="breadcrumb align-items-center mb-0 lh-1">

                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('broker#brokerDashboard') }}">

                            <i class="ri-home-8-line fs-15 text-primary me-1"></i>

                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>

                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('purchase#list') }}" class="text-decoration-none">

                            <span class="text-body fs-14 hover">
                                ဝယ်ယူမှုမှတ်တမ်းများ
                            </span>

                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('puchasePayment#show', $purchase->id) }}" class="text-decoration-none">

                            <span class="text-body fs-14 hover">
                                ငွေပေးချေမှု အခြေအနေ
                            </span>

                        </a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">

                        <span class="text-secondary">
                            ငွေပေးချေမှု
                        </span>

                    </li>

                </ol>
            </nav>

        </div>


        {{-- Payment Form --}}

        <div class="payment-page">

            <div class="payment-card">

                {{-- =========================================
             HEADER
            ========================================== --}}
                <div class="payment-header">

                    <div class="payment-header-content">

                        <div class="payment-heading">

                            <div class="payment-heading-icon">
                                <i class="fa-solid fa-money-check-dollar"></i>
                            </div>

                            <div>
                                <h3 class=" text-white">
                                    ငွေပေးချေမှု စာရင်းသွင်းရန်
                                </h3>

                                <p>
                                    ဝယ်ယူမှုအတွက် ငွေပေးချေမှု အချက်အလက်များကို ဖြည့်သွင်းပါ
                                </p>
                            </div>

                        </div>

                    </div>

                </div>


                {{-- =========================================
             FORM
            ========================================== --}}
                <div class="payment-form-area">

                    <form action="{{ route('purchasePayment#create') }}" method="POST" enctype="multipart/form-data">

                        @csrf

                        {{-- Purchase ID --}}
                        <input type="hidden" name="purchaseId" value="{{ $purchase->id }}">


                        <div class="row">

                            {{-- =================================
                         1. REMAINING AMOUNT
                    ================================== --}}
                            <div class="col-md-6">

                                <div class="payment-field">

                                    <label class="payment-label">

                                        <i class="fa-solid fa-wallet"></i>

                                        ပေးချေရန်ကျန်ရှိသောပမာဏ

                                    </label>

                                    <div class="payment-input-wrapper">

                                        {{-- <i class="payment-input-icon fa-solid fa-money-bill-wave"></i> --}}

                                        <input type="text" id="totalAmount" name="totalAmount" readonly
                                            class="payment-input @error('totalAmount') is-invalid @enderror"
                                            value="{{ old('totalAmount', $purchase->total_amount - $paidAmount) }}">

                                    </div>

                                    @error('totalAmount')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- =================================
                         2. PAID AMOUNT
                    ================================== --}}
                            <div class="col-md-6">

                                <div class="payment-field">

                                    <label class="payment-label">

                                        <i class="fa-solid fa-hand-holding-dollar"></i>

                                        ပေးချေမည့်ပမာဏ

                                    </label>

                                    <div class="payment-input-wrapper">

                                        {{-- <i class="payment-input-icon fa-solid fa-coins"></i> --}}

                                        <input type="number" step="0.01" min="1" id="paidAmount"
                                            name="paidAmount"
                                            class="payment-input @error('paidAmount') is-invalid @enderror"
                                            value="{{ old('paidAmount') }}" placeholder="ပေးချေမည့်ပမာဏထည့်ပါ" required>

                                    </div>

                                    @error('paidAmount')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- =================================
                         3. PAYMENT METHOD
                    ================================== --}}
                            <div class="col-md-6">

                                <div class="payment-field">

                                    <label class="payment-label">

                                        <i class="fa-solid fa-building-columns"></i>

                                        ငွေပေးချေမှုစနစ်

                                    </label>

                                    <div class="payment-input-wrapper">

                                        {{-- <i class="payment-input-icon fa-solid fa-credit-card"></i> --}}

                                        <select name="farmerPaymentMethodId" id="farmerPaymentMethodId"
                                            class="payment-select @error('farmerPaymentMethod') is-invalid @enderror"
                                            required>

                                            <option value="">
                                                ငွေပေးချေမှုစနစ်ရွေးချယ်ပါ
                                            </option>

                                            @foreach ($farmerPaymentMethod as $item)
                                                <option value="{{ $item->id }}"
                                                    data-account="{{ $item->account_number }}"
                                                    data-name="{{ $item->account_name }}"
                                                    {{ old('farmerPaymentMethodId') == $item->id ? 'selected' : '' }}>

                                                    {{ $item->method_type }}
                                                    -
                                                    {{ $item->account_name }}

                                                </option>
                                            @endforeach

                                        </select>

                                    </div>

                                    @error('farmerPaymentMethodId')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- =================================
                         4. RECEIVER ACCOUNT
                    ================================== --}}
                            <div class="col-md-6">

                                <div class="payment-field">

                                    <label class="payment-label">

                                        <i class="fa-solid fa-building-user"></i>

                                        ငွေလက်ခံသူ Account Number

                                    </label>

                                    <div class="payment-input-wrapper">

                                        {{-- <i class="payment-input-icon fa-solid fa-hashtag"></i> --}}

                                        <input type="text" name="receiverAccountNumber" id="receiverAccountNumber"
                                            class="payment-input" value="{{ old('receiverAccountNumber') }}"
                                            placeholder="ငွေလက်ခံသူ Account Number" readonly>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================
                         5. SENDER NAME
                    ================================== --}}
                            <div class="col-md-6">

                                <div class="payment-field">

                                    <label class="payment-label">

                                        <i class="fa-solid fa-user"></i>

                                        ငွေလွှဲသူ၏ အကောင့်အမည်

                                    </label>

                                    <div class="payment-input-wrapper">

                                        {{-- <i class="payment-input-icon fa-solid fa-user-circle"></i> --}}

                                        <input type="text" name="senderName" id="senderName"
                                            class="payment-input @error('senderName') is-invalid @enderror"
                                            value="{{ old('senderName') }}" placeholder="ငွေလွှဲသူ၏ အကောင့်အမည်ထည့်ပါ"
                                            required>

                                    </div>

                                    @error('senderName')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- =================================
                         6. SENDER ACCOUNT
                    ================================== --}}
                            <div class="col-md-6">

                                <div class="payment-field">

                                    <label class="payment-label">

                                        <i class="fa-solid fa-mobile-screen-button"></i>

                                        ငွေလွှဲသူ၏ အကောင့်နံပါတ်

                                    </label>

                                    <div class="payment-input-wrapper">

                                        {{-- <i class="payment-input-icon fa-solid fa-phone"></i> --}}

                                        <input type="text" name="senderAccountNumber" id="senderAccountNumber"
                                            class="payment-input @error('senderAccountNumber') is-invalid @enderror"
                                            value="{{ old('senderAccountNumber') }}"
                                            placeholder="ဖုန်းနံပါတ် / Account Number" required>

                                    </div>

                                    @error('senderAccountNumber')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- =================================
                         7. PAYMENT DATE
                    ================================== --}}
                            <div class="col-md-6">

                                <div class="payment-field">

                                    <label class="payment-label">

                                        <i class="fa-solid fa-calendar-days"></i>

                                        ငွေလွှဲသည့်နေ့

                                    </label>

                                    <div class="payment-input-wrapper">

                                        {{-- <i class="payment-input-icon fa-solid fa-calendar-check"></i> --}}

                                        <input type="date" name="paymentDate" id="paymentDate"
                                            class="payment-input @error('paymentDate') is-invalid @enderror"
                                            value="{{ old('paymentDate', date('Y-m-d')) }}" required>

                                    </div>

                                    @error('paymentDate')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- =================================
                         8. PAYMENT IMAGE
                    ================================== --}}
                            <div class="col-12">

                                <div class="payment-field">

                                    <label class="payment-label">

                                        <i class="fa-solid fa-image"></i>

                                        ငွေလွှဲအထောက်အထားပုံ

                                    </label>

                                    <div class="payment-upload">

                                        <div class="payment-upload-icon">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </div>

                                        <div class="mb-2 fw-semibold">
                                            ငွေလွှဲအထောက်အထားပုံ တင်ရန်
                                        </div>

                                        <small class="text-muted d-block mb-3">
                                            JPG, JPEG, PNG, WEBP ပုံများကိုသာ ထည့်နိုင်ပါသည်။
                                        </small>

                                        <input type="file" name="paymentImage" id="paymentImage"
                                            class="form-control payment-file @error('paymentImage') is-invalid @enderror"
                                            accept="image/jpeg,image/png,image/jpg,image/webp" required>

                                        @error('paymentImage')
                                            <div class="invalid-feedback d-block">
                                                {{ $message }}
                                            </div>
                                        @enderror


                                        {{-- IMAGE PREVIEW --}}
                                        <div class="payment-preview d-none" id="imagePreviewSection">

                                            <div class="fw-semibold mb-2">
                                                <i class="fa-solid fa-eye me-1"></i>
                                                ပုံ Preview
                                            </div>

                                            <img id="imagePreview" src="" alt="Payment Preview">

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- =================================
                     SUBMIT BUTTON
                ================================== --}}
                        <div class="d-flex justify-content-center mt-3">

                            <button id="submitBtn" class="payment-submit" type="submit">

                                <i class="fa-solid fa-circle-check"></i>

                                ပေးချေမည်

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>
@endsection


@section('js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==========================================
            // Payment Method
            // ==========================================

            const paymentMethod =
                document.getElementById('farmerPaymentMethodId');

            const receiverAccount =
                document.getElementById('receiverAccountNumber');


            paymentMethod.addEventListener('change', function() {

                const selected =
                    this.options[this.selectedIndex];

                const account =
                    selected.dataset.account || '';

                receiverAccount.value = account;

            });


            // ==========================================
            // Payment Image Preview
            // ==========================================

            const paymentImage =
                document.getElementById('paymentImage');

            const imagePreview =
                document.getElementById('imagePreview');

            const imagePreviewSection =
                document.getElementById('imagePreviewSection');


            paymentImage.addEventListener('change', function(event) {

                const file = event.target.files[0];

                if (!file) {

                    imagePreviewSection.classList.add('d-none');

                    imagePreview.src = '';

                    return;
                }


                // Check image
                if (!file.type.startsWith('image/')) {

                    paymentImage.value = '';

                    imagePreviewSection.classList.add('d-none');

                    imagePreview.src = '';

                    alert('ပုံဖိုင်ကိုသာ ရွေးချယ်ပေးပါ။');

                    return;
                }


                const reader = new FileReader();

                reader.onload = function(e) {

                    imagePreview.src = e.target.result;

                    imagePreviewSection.classList.remove('d-none');

                };

                reader.readAsDataURL(file);

            });


            // ==========================================
            // Paid Amount Validation
            // ==========================================

            const paidAmount =
                document.getElementById('paidAmount');

            const totalAmount =
                document.getElementById('totalAmount');


            paidAmount.addEventListener('input', function() {

                const remaining =
                    parseFloat(totalAmount.value) || 0;

                const paid =
                    parseFloat(this.value) || 0;


                if (paid > remaining) {

                    this.setCustomValidity(
                        'ပေးချေမည့်ပမာဏသည် ကျန်ရှိသောပမာဏထက် မများရပါ။'
                    );

                } else {

                    this.setCustomValidity('');

                }

            });


            // ==========================================
            // Submit Button
            // ==========================================

            const form =
                document.querySelector('form');

            const submitBtn =
                document.getElementById('submitBtn');


            form.addEventListener('submit', function() {

                submitBtn.disabled = true;

                submitBtn.innerHTML =
                    '<span class="spinner-border spinner-border-sm me-1"></span>' +
                    'လုပ်ဆောင်နေပါသည်...';

            });


            // ==========================================
            // Auto Load Receiver Account
            // When validation error occurs
            // ==========================================

            if (paymentMethod.value) {

                const selected =
                    paymentMethod.options[paymentMethod.selectedIndex];

                receiverAccount.value =
                    selected.dataset.account || '';

            }

        });
    </script>
@endsection
