@extends('broker.layout.main')

@section('content')
    <div class="container-fluid py-4">

        {{-- =========================================================
        Header
    ========================================================== --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

            <div>

                <div class="d-flex align-items-center">

                    <div class="bg-success bg-opacity-10 text-success rounded-3
                           d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;">

                        <i class="fa-solid fa-money-bill-transfer fs-5"></i>

                    </div>

                    <div class="ms-3">

                        <h4 class="fw-bold mb-1">
                            ပို့ဆောင်ခ ပေးချေခြင်း
                        </h4>

                        <small class="text-muted">
                            Shipment #{{ $shipment->id }}
                            အတွက် ပို့ဆောင်ခ ပေးချေခြင်း
                        </small>

                    </div>

                </div>

            </div>


            <a href="{{ route('broker#shipment#detail', $shipment->id) }}"
                class="btn btn-outline-secondary">

                <i class="fa-solid fa-arrow-left me-1"></i>

                Shipment အသေးစိတ်သို့

            </a>

        </div>



        {{-- =========================================================
        Validation Errors
    ========================================================== --}}
        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm mb-4">

                <div class="fw-bold mb-2">

                    <i class="fa-solid fa-circle-exclamation me-2"></i>

                    အချက်အလက်များကို ပြန်လည်စစ်ဆေးပေးပါ။

                </div>

                <ul class="mb-0 ps-4">

                    @foreach ($errors->all() as $error)
                        <li>
                            {{ $error }}
                        </li>
                    @endforeach

                </ul>

            </div>
        @endif



        {{-- =========================================================
        Main
    ========================================================== --}}
        <div class="row justify-content-center">

            <div class="col-xl-9 col-lg-10">


                {{-- =================================================
                Shipment Summary
            ================================================== --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-body p-4">

                        <div class="row g-3">

                            {{-- Shipment --}}
                            <div class="col-md-4">

                                <div class="bg-light rounded-3 p-3 h-100">

                                    <small class="text-muted d-block mb-1">

                                        Shipment အမှတ်

                                    </small>

                                    <h6 class="fw-bold mb-0">

                                        #{{ $shipment->id }}

                                    </h6>

                                </div>

                            </div>


                            {{-- Driver --}}
                            <div class="col-md-4">

                                <div class="bg-light rounded-3 p-3 h-100">

                                    <small class="text-muted d-block mb-1">

                                        ယာဉ်မောင်း

                                    </small>

                                    <h6 class="fw-bold mb-0">

                                        {{ $shipment->driver_name ?? '-' }}

                                    </h6>

                                </div>

                            </div>


                            {{-- Vehicle --}}
                            <div class="col-md-4">

                                <div class="bg-light rounded-3 p-3 h-100">

                                    <small class="text-muted d-block mb-1">

                                        ယာဉ်နံပါတ်

                                    </small>

                                    <h6 class="fw-bold mb-0">

                                        {{ $shipment->vehicle_number ?? '-' }}

                                    </h6>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                {{-- =================================================
                Payment Card
            ================================================== --}}
                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white border-0 p-4">

                        <div class="d-flex align-items-center">

                            <div class="bg-success bg-opacity-10 text-success rounded-3
                                   d-flex align-items-center justify-content-center"
                                style="width:44px;height:44px;">

                                <i class="fa-solid fa-wallet"></i>

                            </div>

                            <div class="ms-3">

                                <h5 class="fw-bold mb-1">

                                    ပို့ဆောင်ခ ငွေပေးချေမှု

                                </h5>

                                <small class="text-muted">

                                    Driver ထံသို့ ပေးချေရမည့် ပို့ဆောင်ခ

                                </small>

                            </div>

                        </div>

                    </div>


                    <div class="card-body p-4">


                        {{-- =================================================
                        Delivery Fee
                    ================================================== --}}
                        <div
                            class="rounded-4 bg-success bg-opacity-10
                               border border-success border-opacity-25
                               p-4 mb-4 text-center">

                            <small class="text-muted d-block mb-2">

                                ပေးချေရမည့် ပို့ဆောင်ခ

                            </small>

                            <div class="display-5 fw-bold text-success">

                                {{ number_format($shipment->delivery_fee, 0) }}

                                <span class="fs-5">
                                    ကျပ်
                                </span>

                            </div>

                            <small class="text-muted">

                                Shipment မှ တွက်ချက်ထားသော ပို့ဆောင်ခ

                            </small>

                        </div>



                        {{-- =================================================
                        Payment Form
                    ================================================== --}}
                        <form
                            action="{{ route('broker#shipment#storeDeliveryFeePayment', $shipment->id) }}"
                            method="POST" enctype="multipart/form-data">

                            @csrf


                            {{-- =================================================
                            Driver Payment Method
                        ================================================== --}}
                            <div class="mb-4">

                                <label class="form-label fw-semibold">

                                    <i class="fa-solid fa-wallet text-success me-1"></i>

                                    ငွေလက်ခံမည့် နည်းလမ်း

                                    <span class="text-danger">*</span>

                                </label>


                                @if ($paymentMethods->count() > 0)
                                    <select name="payment_method_id" id="payment_method_id"
                                        class="form-select form-select-lg
                                           @error('payment_method_id') is-invalid @enderror">

                                        <option value="">

                                            -- ငွေလက်ခံမည့်နည်းလမ်း ရွေးချယ်ပါ --

                                        </option>


                                        @foreach ($paymentMethods as $method)
                                            <option value="{{ $method->id }}"
                                                data-account-name="{{ $method->account_name }}"
                                                data-account-number="{{ $method->account_number }}"
                                                {{ old('payment_method_id') == $method->id ? 'selected' : '' }}>

                                                {{ $method->method_type }}

                                            </option>
                                        @endforeach

                                    </select>


                                    @error('payment_method_id')
                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>
                                    @enderror
                                @else
                                    <div class="alert alert-warning mb-0">

                                        <i class="fa-solid fa-triangle-exclamation me-2"></i>

                                        ဒီ Driver အတွက် အတည်ပြုပြီးသား
                                        ငွေလက်ခံမည့်နည်းလမ်း မရှိသေးပါ။

                                    </div>
                                @endif

                            </div>



                            {{-- =================================================
                            Receiver Account
                        ================================================== --}}
                            <div id="receiverAccount" class="row g-3 mb-4 d-none">

                                <div class="col-md-6">

                                    <div class="border rounded-3 p-3 bg-light">

                                        <small class="text-muted d-block mb-1">

                                            ငွေလက်ခံသူအမည်

                                        </small>

                                        <div id="receiverAccountName" class="fw-bold">

                                            -

                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="border rounded-3 p-3 bg-light">

                                        <small class="text-muted d-block mb-1">

                                            ငွေလက်ခံသူ Account Number

                                        </small>

                                        <div id="receiverAccountNumber" class="fw-bold text-success">

                                            -

                                        </div>

                                    </div>

                                </div>

                            </div>



                            {{-- =================================================
                            Sender Information
                        ================================================== --}}
                            <div class="border-top pt-4 mb-4">

                                <h6 class="fw-bold mb-1">

                                    <i class="fa-solid fa-user text-primary me-2"></i>

                                    ငွေလွှဲသူ၏ အချက်အလက်

                                </h6>

                                <small class="text-muted">

                                    ငွေကို လွှဲပေးခဲ့သော Account အချက်အလက်ကို
                                    ထည့်သွင်းပါ။

                                </small>

                            </div>



                            <div class="row g-3 mb-4">


                                {{-- Account Name --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">

                                        ငွေလွှဲသူအမည်

                                        <span class="text-danger">*</span>

                                    </label>

                                    <input type="text" name="account_name" value="{{ old('account_name') }}"
                                        class="form-control form-control-lg
                                           @error('account_name') is-invalid @enderror"
                                        placeholder="ငွေလွှဲသူအမည် ထည့်ပါ">


                                    @error('account_name')
                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>
                                    @enderror

                                </div>



                                {{-- Account Number --}}
                                <div class="col-md-6">

                                    <label class="form-label fw-semibold">

                                        ငွေလွှဲသူ Account Number

                                        <span class="text-danger">*</span>

                                    </label>

                                    <input type="text" name="account_number" value="{{ old('account_number') }}"
                                        class="form-control form-control-lg
                                           @error('account_number') is-invalid @enderror"
                                        placeholder="Account Number ထည့်ပါ">


                                    @error('account_number')
                                        <div class="invalid-feedback">

                                            {{ $message }}

                                        </div>
                                    @enderror

                                </div>

                            </div>



                            {{-- =================================================
                            Receipt
                        ================================================== --}}
                            <div class="mb-4">

                                <label class="form-label fw-semibold">

                                    <i class="fa-solid fa-image text-primary me-1"></i>

                                    ငွေလွှဲပြေစာ

                                    <span class="text-danger">*</span>

                                </label>


                                <input type="file" name="image" accept="image/jpeg,image/png,image/webp"
                                    class="form-control form-control-lg
                                       @error('image') is-invalid @enderror">


                                <div class="form-text">

                                    JPG, JPEG, PNG, WEBP ဖိုင်များသာ တင်နိုင်ပါသည်။
                                    အများဆုံး 5MB ဖြစ်ပါသည်။

                                </div>


                                @error('image')
                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>
                                @enderror

                            </div>



                            {{-- =================================================
                            Warning
                        ================================================== --}}
                            <div class="alert alert-warning border-0">

                                <div class="d-flex">

                                    <i class="fa-solid fa-circle-exclamation mt-1 me-2"></i>

                                    <div>

                                        <div class="fw-semibold mb-1">

                                            ငွေပေးချေမှု မတင်သွင်းမီ စစ်ဆေးပါ

                                        </div>

                                        <small>

                                            ငွေလက်ခံမည့် Account Number ကို
                                            သေချာစစ်ဆေးပြီးမှ ငွေလွှဲပါ။
                                            ငွေလွှဲပြေစာပုံကိုလည်း မှန်ကန်စွာ
                                            တင်ပေးပါ။

                                        </small>

                                    </div>

                                </div>

                            </div>



                            {{-- =================================================
                            Submit
                        ================================================== --}}
                            <div class="d-flex justify-content-end gap-2 pt-3">

                                <a href="{{ route('broker#shipment#detail', $shipment->id) }}"
                                    class="btn btn-outline-secondary px-4">

                                    <i class="fa-solid fa-xmark me-1"></i>

                                    မလုပ်တော့ပါ

                                </a>


                                @if ($paymentMethods->count() > 0)
                                    <button type="submit" class="btn btn-success px-4"
                                        onclick="return confirm(
                                        'ပို့ဆောင်ခ ငွေပေးချေမှုကို တင်သွင်းမလား?'
                                    )">

                                        <i class="fa-solid fa-paper-plane me-2"></i>

                                        ငွေပေးချေမှု တင်သွင်းရန်

                                    </button>
                                @endif

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
@section('js')
<script>

    document.addEventListener(
        'DOMContentLoaded',
        function () {

            const paymentMethod =
                document.getElementById(
                    'payment_method_id'
                );

            const receiverAccount =
                document.getElementById(
                    'receiverAccount'
                );

            const receiverName =
                document.getElementById(
                    'receiverAccountName'
                );

            const receiverNumber =
                document.getElementById(
                    'receiverAccountNumber'
                );


            if (!paymentMethod) {
                return;
            }


            function showPaymentAccount() {

                const selected =
                    paymentMethod.options[
                        paymentMethod.selectedIndex
                    ];


                if (
                    !selected ||
                    !selected.value
                ) {

                    receiverAccount.classList.add(
                        'd-none'
                    );

                    receiverName.textContent = '-';

                    receiverNumber.textContent = '-';

                    return;

                }


                const accountName =
                    selected.dataset.accountName || '-';

                const accountNumber =
                    selected.dataset.accountNumber || '-';


                receiverName.textContent =
                    accountName;

                receiverNumber.textContent =
                    accountNumber;


                receiverAccount.classList.remove(
                    'd-none'
                );

            }


            paymentMethod.addEventListener(
                'change',
                showPaymentAccount
            );


            // Old value ရှိရင် ပြန်ပြ
            showPaymentAccount();

        }

    );

</script>
@endsection
