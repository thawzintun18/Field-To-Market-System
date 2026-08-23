@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ငွေလက်ခံအကောင့်များ ထည့်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#dashboard') }}">ပင်မစာမျက်နှာ</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer#paymentPage') }}">ငွေလက်ခံအကောင့်များ ထည့်နိုင်ပါသည်</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer#paymentList') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-8 offset-md-2">
                <div class="card ">
                    <div class="card-body">

                        <form action="{{ route('farmer#createPayment') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">အကောင့်အမျိုးအစား</label>
                                    <input type="text" name="accType" value="{{ old('accType') }}"
                                        placeholder="အကောင့်အမျိုးအစားထည့်ပါ"
                                        class="form-control @error('accType')
                                    is-invalid
                                @enderror">
                                    @error('accType')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">အကောင့်အမည်</label>
                                    <input type="text" name="accName" value="{{ old('accName') }}"
                                        placeholder="အကောင့်အမည်ထည့်ပါ"
                                        class="form-control @error('accName')
                                    is-invalid
                                @enderror">
                                    @error('accName')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">အကောင့်နံပါတ်</label>
                                    <input type="text" name="accNumber" value="{{ old('accNumber') }}"
                                        placeholder="အကောင့်နံပါတ်ထည့်ပါ"
                                        class="form-control @error('accNumber')
                                    is-invalid
                                @enderror">
                                    @error('accNumber')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-center">
                                <button class=" btn btn-info rounded-5 px-5">ထည့်သွင်းမည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="payment-page">

            <div class="row my-3">

                <div class="col-lg-7 col-md-9 mx-auto">

                    <div class="payment-card p-3 p-md-4">

                        {{-- ============================================
                     HEADER
                ============================================= --}}

                        <div class="payment-header mb-4">

                            <div class="payment-header-content">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="payment-header-icon">

                                        <i class="fa-solid fa-wallet"></i>

                                    </div>

                                    <div>

                                        <div class="payment-title">
                                            ငွေလက်ခံအကောင့်အသစ်ထည့်ရန်
                                        </div>

                                        <div class="payment-subtitle">
                                            ငွေလက်ခံရန်အသုံးပြုမည့်
                                            Mobile Payment အကောင့်အချက်အလက်များကို
                                            ဖြည့်သွင်းပါ။
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- ============================================
                     FORM
                ============================================= --}}

                        <div class="payment-form">

                            <form action="{{ route('farmer#createPayment') }}" method="POST" enctype="multipart/form-data">

                                @csrf


                                {{-- ====================================
                             ACCOUNT TYPE
                        ===================================== --}}

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <span class="payment-label-icon">
                                            <i class="fa-solid fa-wallet"></i>
                                        </span>

                                        အကောင့်အမျိုးအစား

                                    </label>


                                    <div class="payment-input-wrapper">

                                        <select name="accType"
                                            class="payment-select
                                    @error('accType') is-invalid @enderror">

                                            <option value="" selected disabled>
                                                အကောင့်အမျိုးအစားရွေးချယ်ပါ
                                            </option>

                                            <option value="KBZpay" {{ old('accType') == 'KBZpay' ? 'selected' : '' }}>
                                                KBZpay
                                            </option>

                                            <option value="Wavepay" {{ old('accType') == 'Wavepay' ? 'selected' : '' }}>
                                                Wavepay
                                            </option>

                                        </select>

                                    </div>


                                    @error('accType')
                                        <div class="payment-error">
                                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ====================================
                             ACCOUNT NAME
                        ===================================== --}}

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <span class="payment-label-icon">
                                            <i class="fa-solid fa-user"></i>
                                        </span>

                                        အကောင့်အမည်

                                    </label>


                                    <div class="payment-input-wrapper">

                                        <input type="text" name="accName" value="{{ old('accName') }}"
                                            placeholder="အကောင့်အမည်ထည့်ပါ"
                                            class="payment-input
                                    @error('accName') is-invalid @enderror">

                                    </div>


                                    @error('accName')
                                        <div class="payment-error">
                                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ====================================
                             ACCOUNT NUMBER
                        ===================================== --}}

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <span class="payment-label-icon">
                                            <i class="fa-solid fa-hashtag"></i>
                                        </span>

                                        အကောင့်နံပါတ်

                                    </label>


                                    <div class="payment-input-wrapper">

                                        <input type="text" name="accNumber" value="{{ old('accNumber') }}"
                                            placeholder="အကောင့်နံပါတ်ထည့်ပါ"
                                            class="payment-input
                                    @error('accNumber') is-invalid @enderror">

                                    </div>


                                    @error('accNumber')
                                        <div class="payment-error">
                                            <i class="fa-solid fa-circle-exclamation me-1"></i>
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- ====================================
                             BUTTON
                        ===================================== --}}

                                <div class="payment-submit-wrapper">

                                    <button type="submit" class="payment-submit-btn">

                                        <i class="fa-solid fa-plus me-2"></i>

                                        အကောင့်ထည့်သွင်းမည်

                                        <i class="fa-solid fa-arrow-right ms-2"></i>

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection
