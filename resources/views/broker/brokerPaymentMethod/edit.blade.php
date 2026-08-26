@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ငွေလက်ခံအကောင့် ပြင်ဆင်ခြင်း
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb align-items-center mb-0 lh-1">
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('broker#brokerDashboard') }}">
                            <i class="ri-home-8-line fs-15 text-primary me-1">
                            </i>
                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>
                        </a>
                    </li>

                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('brokerPaymentMethod#directPage') }}">
                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>
                        </a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            ငွေလက်ခံအကောင့် ပြင်ဆင်ခြင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>




        <div class="payment-update-section">

            <div class="payment-update-card">

                {{-- ================================
             HEADER
        ================================= --}}
                <div class="payment-update-header">

                    <div class="payment-update-icon">
                        <i class="fa-solid fa-wallet"></i>
                    </div>

                    <h4>
                        ငွေလက်ခံအကောင့် ပြင်ဆင်ရန်
                    </h4>

                    <p>
                        ငွေလက်ခံနည်းလမ်းနှင့် အကောင့်အချက်အလက်များကို ပြင်ဆင်နိုင်ပါသည်
                    </p>

                </div>


                <form action="{{ route('brokerPaymentMethod#update', $brokerPayment->id) }}" method="post">

                    @csrf

                    {{-- ================================
                 PAYMENT METHOD
            ================================= --}}
                    <div class="payment-update-group">

                        <label class="payment-update-label">

                            <i class="fa-solid fa-credit-card"></i>

                            ငွေလက်ခံနည်းလမ်း

                        </label>


                        <div class="payment-input-wrapper">

                            <i class="fa-solid fa-wallet payment-input-icon"></i>

                            <select name="method_type" id="method_type"
                                class="payment-modern-select @error('method_type') is-invalid @enderror">

                                <option value="">
                                    ငွေလက်ခံနည်းလမ်း ရွေးချယ်ပါ
                                </option>

                                <option value="KBZ Pay"
                                    {{ old('method_type', $brokerPayment->method_type) == 'KBZ Pay' ? 'selected' : '' }}>
                                    KBZ Pay
                                </option>

                                <option value="Wave Pay"
                                    {{ old('method_type', $brokerPayment->method_type) == 'WavePay' ? 'selected' : '' }}>
                                    Wave Pay
                                </option>

                                <option value="AYA Pay"
                                    {{ old('method_type', $brokerPayment->method_type) == 'AYAPay' ? 'selected' : '' }}>
                                    AYA Pay
                                </option>

                                <option value="Yoma Bank"
                                    {{ old('method_type', $brokerPayment->method_type) == 'YomaBank' ? 'selected' : '' }}>
                                    Yoma Bank
                                </option>

                                <option value="CB Bank"
                                    {{ old('method_type', $brokerPayment->method_type) == 'CBBank' ? 'selected' : '' }}>
                                    CB Bank
                                </option>

                            </select>

                        </div>


                        @error('method_type')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- ================================
                 ACCOUNT NAME
            ================================= --}}
                    <div class="payment-update-group">

                        <label class="payment-update-label">

                            <i class="fa-solid fa-user"></i>

                            အကောင့်အမည်

                        </label>


                        <div class="payment-input-wrapper">

                            <i class="fa-solid fa-user payment-input-icon"></i>

                            <input type="text" name="account_name"
                                value="{{ old('account_name', $brokerPayment->account_name) }}" id="floatingInput1"
                                placeholder="အကောင့်အမည်ထည့်ရန်"
                                class="payment-modern-input @error('account_name') is-invalid @enderror" />

                        </div>


                        @error('account_name')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- ================================
                 ACCOUNT NUMBER
            ================================= --}}
                    <div class="payment-update-group">

                        <label class="payment-update-label">

                            <i class="fa-solid fa-hashtag"></i>

                            အကောင့်နံပါတ်

                        </label>


                        <div class="payment-input-wrapper">

                            <i class="fa-solid fa-building-columns payment-input-icon"></i>

                            <input type="text" name="account_number"
                                value="{{ old('account_number', $brokerPayment->account_number) }}" id="floatingInput1"
                                placeholder="အကောင့်နံပါတ်ထည့်ရန်"
                                class="payment-modern-input @error('account_number') is-invalid @enderror" />

                        </div>


                        @error('account_number')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror

                    </div>


                    {{-- ================================
                 UPDATE BUTTON
            ================================= --}}
                    <div class="payment-update-button-wrapper d-flex justify-content-center">

                        <button id="submitBtn" class="payment-update-button" type="submit">

                            <i class="fa-solid fa-rotate"></i>

                            ငွေလက်ခံအကောင့် ပြင်ဆင်မည်

                        </button>

                    </div>

                </form>

            </div>

        </div>
    </div>
@endsection
