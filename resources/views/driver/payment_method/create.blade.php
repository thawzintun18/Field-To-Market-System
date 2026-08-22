@extends('driver.layouts.main')

@section('content')
    <div class="container-fluid py-4">

        <div class="mb-4">

            <a href="{{ route('driver#paymentMethodList') }}" class="text-decoration-none text-muted">

                <i class="fa-solid fa-arrow-left me-1"></i>

                Payment Methods

            </a>

            <h4 class="fw-bold mt-2 mb-1">

                <i class="fa-solid fa-wallet text-primary me-2"></i>

                Payment Method ထည့်ရန်

            </h4>

            <p class="text-muted mb-0">
                ပို့ဆောင်ခ လက်ခံမည့် Account အချက်အလက်များ ထည့်ပါ။
            </p>

        </div>


        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <form
                            action="{{ route('driver#paymentMethodStore') }}"
                            method="POST">

                            @csrf


                            {{-- Method Type --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Payment Method
                                </label>

                                <select name="method_type" class="form-select @error('method_type') is-invalid @enderror">

                                    <option value="">
                                        Payment Method ရွေးချယ်ပါ
                                    </option>

                                    <option value="KBZ Pay"
                                        {{ old('method_type') == 'KBZ Pay' ? 'selected' : '' }}>
                                        KBZ Pay
                                    </option>

                                    <option value="Wave Pay"
                                        {{ old('method_type') == 'Wave Pay' ? 'selected' : '' }}>
                                        Wave Pay
                                    </option>

                                    <option value="KBZ Bank"
                                        {{ old('method_type') == 'KBZ Bank' ? 'selected' : '' }}>
                                        KBZ Bank
                                    </option>

                                    <option value="AYA Bank"
                                        {{ old('method_type') == 'AYA Bank' ? 'selected' : '' }}>
                                        AYA Bank
                                    </option>

                                    <option value="CB Bank"
                                        {{ old('method_type') == 'CB Bank' ? 'selected' : '' }}>
                                        CB Bank
                                    </option>

                                </select>

                                @error('method_type')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Account Name --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    Account Name
                                </label>

                                <input type="text" name="account_name" value="{{ old('account_name') }}"
                                    class="form-control @error('account_name') is-invalid @enderror"
                                    placeholder="Account ပိုင်ရှင်အမည်">

                                @error('account_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Account Number --}}
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    Account Number
                                </label>

                                <input type="text" name="account_number" value="{{ old('account_number') }}"
                                    class="form-control @error('account_number') is-invalid @enderror"
                                    placeholder="09xxxxxxxxx">

                                @error('account_number')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Notice --}}
                            <div class="alert alert-info">

                                <i class="fa-solid fa-circle-info me-1"></i>

                                Payment Method အသစ်ထည့်ပြီးပါက
                                Admin မှ စစ်ဆေးအတည်ပြုပြီးမှ အသုံးပြုနိုင်ပါမည်။

                            </div>


                            <div class="d-flex gap-2">

                                <a href="{{ route('driver#paymentMethodList') }}"
                                    class="btn btn-light flex-grow-1">

                                    Cancel

                                </a>

                                <button type="submit" class="btn btn-primary flex-grow-1">

                                    <i class="fa-solid fa-save me-1"></i>

                                    သိမ်းမည်

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
