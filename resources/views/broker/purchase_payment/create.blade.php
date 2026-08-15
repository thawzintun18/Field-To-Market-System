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
                        <a href="{{ route('purchase#list') }}"
                            class="text-decoration-none">

                            <span class="text-body fs-14 hover">
                                ဝယ်ယူမှုမှတ်တမ်းများ
                            </span>

                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('puchasePayment#show' , $purchase->id) }}"
                            class="text-decoration-none">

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
        <div class="card bg-white p-20 rounded-10 border border-white mb-4">

            <div class="row mt-3">

                <div class="col-md-8 offset-md-2">

                    <form action="{{ route('purchasePayment#create') }}"
                        method="POST"
                        enctype="multipart/form-data">

                        @csrf

                        {{-- Purchase ID --}}
                        <input type="hidden"
                            name="purchaseId"
                            value="{{ $purchase->id }}">


                        {{-- ========================================= --}}
                        {{-- 1. Remaining Amount --}}
                        {{-- ========================================= --}}
                        <div class="mb-20">

                            <label class="label fs-16 mb-2">
                                ပေးချေရန်ကျန်ရှိသောပမာဏ
                            </label>

                            <div class="form-floating">

                                <input type="text"
                                    id="totalAmount"
                                    name="totalAmount"
                                    readonly
                                    class="form-control @error('totalAmount') is-invalid @enderror"
                                    value="{{ old('totalAmount', $purchase->total_amount - $paidAmount) }}">

                                <label for="totalAmount">
                                    ကျန်ရှိသောပမာဏ
                                </label>

                                @error('totalAmount')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- ========================================= --}}
                        {{-- 2. Paid Amount --}}
                        {{-- ========================================= --}}
                        <div class="mb-20">

                            <label class="label fs-16 mb-2">
                                ပေးချေမည့်ပမာဏ
                            </label>

                            <div class="form-floating">

                                <input type="number"
                                    step="0.01"
                                    min="1"
                                    id="paidAmount"
                                    name="paidAmount"
                                    class="form-control @error('paidAmount') is-invalid @enderror"
                                    value="{{ old('paidAmount') }}"
                                    placeholder="ပေးချေမည့်ပမာဏ"
                                    required>

                                <label for="paidAmount">
                                    ပေးချေမည့်ပမာဏထည့်ရန်
                                </label>

                                @error('paidAmount')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- ========================================= --}}
                        {{-- 3. Payment Method --}}
                        {{-- ========================================= --}}
                        <div class="mb-20">

                            <label class="label fs-16 mb-2">
                                ငွေပေးချေမှုစနစ်
                            </label>

                            <div class="form-floating">

                                <select name="farmerPaymentMethodId"
                                    id="farmerPaymentMethodId"
                                    class="form-select @error('farmerPaymentMethod') is-invalid @enderror"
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

                                <label for="farmerPaymentMethodId">
                                    ငွေပေးချေမှုစနစ်ရွေးချယ်ပါ
                                </label>

                                @error('farmerPaymentMethodId')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        {{-- ========================================= --}}
                        {{-- 6. Receiver Account Number --}}
                        {{-- ========================================= --}}
                        <div class="mb-20">

                            <label class="label fs-16 mb-2">
                                ငွေလက်ခံသူ Account Number
                            </label>

                            <div class="form-floating">

                                <input type="text"
                                    name="receiverAccountNumber"
                                    id="receiverAccountNumber"
                                    class="form-control"
                                    value="{{ old('receiverAccountNumber') }}"
                                    placeholder="ငွေလက်ခံသူ Account Number"
                                    readonly>

                                <label for="receiverAccountNumber">
                                    ငွေလက်ခံသူ Account Number
                                </label>

                            </div>

                        </div>


                        {{-- ========================================= --}}
                        {{-- 4. Sender Name --}}
                        {{-- ========================================= --}}
                        <div class="mb-20">

                            <label class="label fs-16 mb-2">
                                ငွေလွှဲသူ၏ အကောင့်အမည်
                            </label>

                            <div class="form-floating">

                                <input type="text"
                                    name="senderName"
                                    id="senderName"
                                    class="form-control @error('senderName') is-invalid @enderror"
                                    value="{{ old('senderName') }}"
                                    placeholder="ငွေလွှဲသူ၏ အကောင့်အမည်"
                                    required>

                                <label for="senderName">
                                    ငွေလွှဲသူ၏ အကောင့်အမည်ထည့်ရန်
                                </label>

                                @error('senderName')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- ========================================= --}}
                        {{-- 5. Sender Phone / Account Number --}}
                        {{-- ========================================= --}}
                        <div class="mb-20">

                            <label class="label fs-16 mb-2">
                                ငွေလွှဲသူ၏ အကောင့်နံပါတ်
                            </label>

                            <div class="form-floating">

                                <input type="text"
                                    name="senderAccountNumber"
                                    id="senderAccountNumber"
                                    class="form-control @error('senderAccountNumber') is-invalid @enderror"
                                    value="{{ old('senderAccountNumber') }}"
                                    placeholder="ဖုန်းနံပါတ် / Account Number"
                                    required>

                                <label for="senderAccountNumber">
                                    ငွေလွှဲသူ၏ အကောင့်နံပါတ် ထည့်ရန်
                                </label>

                                @error('senderAccountNumber')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>

                        {{-- ========================================= --}}
                        {{-- 8. Payment Date --}}
                        {{-- ========================================= --}}
                        <div class="mb-20">

                            <label class="label fs-16 mb-2">
                                ငွေလွှဲသည့်နေ့
                            </label>

                            <div class="form-floating">

                                <input type="date"
                                    name="paymentDate"
                                    id="paymentDate"
                                    class="form-control @error('paymentDate') is-invalid @enderror"
                                    value="{{ old('paymentDate', date('Y-m-d')) }}"
                                    required>

                                <label for="paymentDate">
                                    ငွေလွှဲသည့်နေ့ရွေးရန်
                                </label>

                                @error('paymentDate')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>


                        {{-- ========================================= --}}
                        {{-- 9. Payment Screenshot --}}
                        {{-- ========================================= --}}
                        <div class="mb-20">

                            <label class="label fs-16 mb-2">
                                ငွေလွှဲအထောက်အထားပုံ
                            </label>

                            <div class="border rounded-3 p-3">

                                <input type="file"
                                    name="paymentImage"
                                    id="paymentImage"
                                    class="form-control @error('paymentImage') is-invalid @enderror"
                                    accept="image/jpeg,image/png,image/jpg,image/webp"
                                    required>

                                <small class="text-muted d-block mt-2">
                                    JPG, JPEG, PNG, WEBP ပုံများကိုသာ ထည့်နိုင်ပါသည်။
                                </small>

                                @error('paymentImage')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                                {{-- Image Preview --}}
                                <div class="mt-3 d-none" id="imagePreviewSection">

                                    <label class="fw-semibold mb-2">
                                        ပုံ Preview
                                    </label>

                                    <div>
                                        <img id="imagePreview"
                                            src=""
                                            alt="Payment Preview"
                                            class="img-fluid rounded-3 border"
                                            style="max-height: 300px;">
                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- ========================================= --}}
                        {{-- Submit --}}
                        {{-- ========================================= --}}
                        <div class="d-flex justify-content-center gap-2 mt-4">

                            <button id="submitBtn"
                                class="btn btn-primary fw-normal text-white px-4"
                                type="submit">

                                <i class="ri-bank-card-line me-1"></i>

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

    document.addEventListener('DOMContentLoaded', function () {

        // ==========================================
        // Payment Method
        // ==========================================

        const paymentMethod =
            document.getElementById('farmerPaymentMethodId');

        const receiverAccount =
            document.getElementById('receiverAccountNumber');


        paymentMethod.addEventListener('change', function () {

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


        paymentImage.addEventListener('change', function (event) {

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

            reader.onload = function (e) {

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


        paidAmount.addEventListener('input', function () {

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


        form.addEventListener('submit', function () {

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
