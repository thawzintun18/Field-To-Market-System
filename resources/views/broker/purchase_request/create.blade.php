@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                သီးနှံဝယ်ယူရန် တောင်းဆိုချက်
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
                    <li aria-current="page" class="breadcrumb-item active">
                        <a href="{{ route('purchase_request#farmer_crop_list') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                စိုက်ပျိုးသီးနှံစာရင်း
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            သီးနှံဝယ်ယူရန် တောင်းဆိုချက်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <h3 class=" my-3" style="text-align: justify; line-height: 30px;"> {{ $farmer_crop[0]->farmer_name }} ၏
                စိုက်ပျိုးမြေ {{ $farmer_crop[0]->farm_size_acre }}
                ဧကတွင် စိုက်ပျိုးထားသော {{ $farmer_crop[0]->name }} သီးနှံ၏ စုစုပေါင်းအထွက်နှုန်း
                {{ $farmer_crop[0]->total_quantity }}
                @if ($farmer_crop[0]->unit == 'basket')
                    တင်း
                @elseif ($farmer_crop[0]->unit == 'viss')
                    ပိဿာ
                @elseif ($farmer_crop[0]->unit == 'kg')
                    ကီလိုဂရမ်
                @elseif ($farmer_crop[0]->unit == 'ton')
                    တန်
                @endif တွင် ၀ယ်ယူရန် တောင်းဆိုချက်တင်မည်။
            </h3>
            <div class="row mt-3">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('purchase_request#create') }}" method="post">
                        @csrf

                        <input type="hidden" name="farmer_crop_id" value="{{ $farmer_crop_id }}">
                        <input type="hidden" name="broker_id" value="{{ $broker_id }}">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                ကမ်းလှမ်းဈေးနှုန်း (တစ်ယူနစ်လျှင်)
                            </label>
                            <div class="form-floating">
                                <input
                                    class="form-control @error('offered_price')
                                    is-invalid
                                @enderror"
                                    name="offered_price" value="{{ old('offered_price') }}" id="floatingInput1"
                                    placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    ကမ်းလှမ်းဈေးနှုန်းထည့်ရန်
                                </label>
                                @error('offered_price')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                ဝယ်ယူလိုသော အရေအတွက်
                            </label>
                            <div class="form-floating">
                                <input
                                    class="form-control @error('requested_quantity')
                                    is-invalid
                                @enderror"
                                    name="requested_quantity" value="{{ old('requested_quantity') }}" id="floatingInput1"
                                    placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    ဝယ်ယူလိုသော အရေအတွက်ထည့်ရန်
                                </label>
                                @error('requested_quantity')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button class="btn btn-primary fw-normal text-white" type="submit">
                                တောင်းဆိုချက် တင်မည်
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div> --}}

        <div class="purchase-page">

            <div class="purchase-card">

                {{-- =====================================================
            HEADER
        ====================================================== --}}
                <div class="purchase-header">

                    <div class="purchase-header-content">

                        <div class="purchase-icon">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>

                        <h2 class="purchase-title text-white">
                            သီးနှံဝယ်ယူရန် တောင်းဆိုချက်တင်မည်
                        </h2>

                        <p class="purchase-subtitle">
                            ဝယ်ယူလိုသော အရေအတွက်နှင့် ကမ်းလှမ်းဈေးနှုန်းကို
                            ဖြည့်သွင်းပြီး တောင်းဆိုချက်တင်ပါ
                        </p>

                    </div>

                </div>


                {{-- =====================================================
            CROP SUMMARY
        ====================================================== --}}
                <div class="crop-summary">

                    <div class="crop-summary-icon">
                        <i class="fa-solid fa-seedling"></i>
                    </div>

                    <div>

                        <p class="crop-summary-label">
                            ဝယ်ယူမည့် သီးနှံအချက်အလက်
                        </p>

                        <p class="crop-summary-value">

                            {{ $farmer_crop[0]->farmer_name }}
                            ၏
                            {{ $farmer_crop[0]->farm_size_acre }}
                            ဧကတွင် စိုက်ပျိုးထားသော

                            <span class="text-success">
                                {{ $farmer_crop[0]->name }}
                            </span>

                            သီးနှံ

                            <br>

                            စုစုပေါင်းအထွက်နှုန်း
                            <span class="text-primary">
                                {{ $farmer_crop[0]->total_quantity }}
                            </span>

                            @if ($farmer_crop[0]->unit == 'basket')
                                တင်း
                            @elseif ($farmer_crop[0]->unit == 'viss')
                                ပိဿာ
                            @elseif ($farmer_crop[0]->unit == 'kg')
                                ကီလိုဂရမ်
                            @elseif ($farmer_crop[0]->unit == 'ton')
                                တန်
                            @endif

                        </p>

                    </div>

                </div>


                {{-- =====================================================
            FORM BODY
        ====================================================== --}}
                <div class="purchase-body">

                    <div class="section-title">

                        <i class="fa-solid fa-file-pen"></i>

                        <span class=" text-white">
                            ဝယ်ယူရန် တောင်းဆိုချက်အချက်အလက်
                        </span>

                    </div>


                    <form action="{{ route('purchase_request#create') }}" method="POST">

                        @csrf


                        {{-- Hidden Data --}}
                        <input type="hidden" name="farmer_crop_id" value="{{ $farmer_crop_id }}">

                        <input type="hidden" name="broker_id" value="{{ $broker_id }}">


                        <div class="row">


                            {{-- =================================================
                        OFFERED PRICE
                    ================================================== --}}

                            {{-- <div class=" d-flex justify-content-center">
                                @if (Auth::user()->phone == null && Auth::user()->address == null && Auth::user()->township == null && Auth::user()->state_region == null)
                                    <p>ကိုယ်ရေးအချက်အလက်များကို ပြည့်စုံအောင်ဖြည့်ပေးပါ</p>
                                    <a href="{{ route('brokerProfile#edit') }}">ကိုယ်ရေးအချက်အလက်ဖြည့်ရန်</a>
                                @endif
                            </div> --}}

                            @if (Auth::user()->phone == null &&
                                    Auth::user()->address == null &&
                                    Auth::user()->township == null &&
                                    Auth::user()->state_region == null)
                                <div class="card profile-alert-card p-3 p-md-4 mb-4">

                                    <div class="d-flex flex-column flex-md-row align-items-center gap-3 position-relative"
                                        style="z-index: 2;">

                                        {{-- Icon --}}
                                        <div class="profile-alert-icon">
                                            <i class="material-symbols-outlined">
                                                person_edit
                                            </i>
                                        </div>

                                        {{-- Content --}}
                                        <div class="flex-grow-1 text-center text-md-start">

                                            <div class="profile-alert-title">
                                                ကိုယ်ရေးအချက်အလက်များ မပြည့်စုံသေးပါ
                                            </div>

                                            <p class="profile-alert-text">
                                                သင့်အကောင့်ကို ပိုမိုပြည့်စုံစွာ အသုံးပြုနိုင်ရန်
                                                ကိုယ်ရေးအချက်အလက်များကို ပြည့်စုံအောင် ဖြည့်ပေးပါ။
                                            </p>

                                            {{-- Progress --}}
                                            <div class="profile-progress">
                                                <div class="profile-progress-bar"></div>
                                            </div>

                                        </div>

                                        {{-- Button --}}
                                        <div>
                                            <a href="{{ route('brokerProfile#edit') }}" class="profile-edit-btn">

                                                <i class="material-symbols-outlined">
                                                    edit
                                                </i>

                                                ကိုယ်ရေးအချက်အလက် <br> ဖြည့်ရန်

                                                <i class="material-symbols-outlined">
                                                    arrow_forward
                                                </i>

                                            </a>
                                        </div>

                                    </div>

                                </div>
                            @endif

                            <div class="col-md-6">

                                <div class="purchase-form-group">

                                    <label class="purchase-label">

                                        <i class="fa-solid fa-money-bill-wave"></i>

                                        ကမ်းလှမ်းဈေးနှုန်း

                                    </label>

                                    <div class="purchase-input-wrapper">

                                        <i class="fa-solid fa-coins purchase-input-icon"></i>

                                        <input type="text" name="offered_price" value="{{ old('offered_price') }}"
                                            class="purchase-input
                                    @error('offered_price')
                                        is-invalid
                                    @enderror"
                                            placeholder="တစ်ယူနစ်လျှင် ဈေးနှုန်းထည့်ရန်"
                                            @if (Auth::user()->phone == null &&
                                                    Auth::user()->address == null &&
                                                    Auth::user()->township == null &&
                                                    Auth::user()->state_region == null) @disabled(true) @endif>

                                    </div>

                                    <div class="input-help">
                                        တစ်ယူနစ်လျှင် ပေးမည့်ဈေးနှုန်းကို ထည့်ပါ
                                    </div>

                                    @error('offered_price')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- =================================================
                        REQUESTED QUANTITY
                    ================================================== --}}
                            <div class="col-md-6">

                                <div class="purchase-form-group">

                                    <label class="purchase-label">

                                        <i class="fa-solid fa-scale-balanced"></i>

                                        ဝယ်ယူလိုသော အရေအတွက်

                                    </label>

                                    <div class="purchase-input-wrapper">

                                        <i class="fa-solid fa-boxes-stacked purchase-input-icon"></i>

                                        <input type="text" name="requested_quantity"
                                            value="{{ old('requested_quantity') }}"
                                            class="purchase-input
                                    @error('requested_quantity')
                                        is-invalid
                                    @enderror"
                                            placeholder="ဝယ်ယူလိုသော အရေအတွက်ထည့်ရန်"
                                            @if (Auth::user()->phone == null &&
                                                    Auth::user()->address == null &&
                                                    Auth::user()->township == null &&
                                                    Auth::user()->state_region == null) @disabled(true) @endif>

                                    </div>

                                    <div class="input-help">

                                        အများဆုံး
                                        {{ $farmer_crop[0]->total_quantity }}

                                        @if ($farmer_crop[0]->unit == 'basket')
                                            တင်း
                                        @elseif ($farmer_crop[0]->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($farmer_crop[0]->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($farmer_crop[0]->unit == 'ton')
                                            တန်
                                        @endif
                                        အထိ ဝယ်ယူနိုင်ပါသည်

                                    </div>

                                    @error('requested_quantity')
                                        <div class="invalid-feedback d-block">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                    SUBMIT
                ================================================== --}}
                        <div class="d-flex justify-content-center mt-3">

                            <button class="purchase-submit" type="submit">

                                <i class="fa-solid fa-paper-plane"></i>

                                တောင်းဆိုချက် တင်မည်

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>
    @if ($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'အမှားရှိပါသည်',
                text: '{{ $errors->first() }}',
                confirmButtonText: 'OK'
            });
        </script>
    @endif
@endsection
