@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ငွေတောင်းခံလွှာ ဖန်တီးခြင်း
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
                        <a class="d-flex align-items-center text-decoration-none" href="{{ route('buyerOrder#list') }}">
                            <span class="text-body fs-14 hover">
                                ဝယ်ယူအော်ဒါစာရင်း
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('buyerOrder#detail', $buyerOrders[0]->id) }}">
                            <span class="text-body fs-14 hover">
                                ဝယ်ယူအော်ဒါအသေးစိတ်
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <span class="text-secondary">
                            ငွေတောင်းခံလွှာ ဖန်တီးခြင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <h3 class=" my-3" style="text-align: justify; line-height: 30px;">
            </h3>
            <div class="row mt-3">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('invoice#create') }}" method="post">
                        @csrf

                        <input type="hidden" name="buyer_order_id" value="{{ $buyerOrders[0]->id }}">

                        <div class="mb-20">
                            <p class=" text-dark fw-bold fs-16 mb-2">
                               {{ $buyerOrders[0]->crop_name }} သီးနှံ ၊ {{ $buyerOrders[0]->quantity_required }}
                               @if ($buyerOrders[0]->unit == 'basket')
                                တင်း
                            @elseif ($buyerOrders[0]->unit == 'viss')
                                ပိဿာ
                            @elseif ($buyerOrders[0]->unit == 'kg')
                                ကီလိုဂရမ်
                            @elseif ($buyerOrders[0]->unit == 'ton')
                                တန်
                            @endif အတွက် တစ်
                            @if ($buyerOrders[0]->unit == 'basket')
                                တင်း
                            @elseif ($buyerOrders[0]->unit == 'viss')
                                ပိဿာ
                            @elseif ($buyerOrders[0]->unit == 'kg')
                                ကီလိုဂရမ်
                            @elseif ($buyerOrders[0]->unit == 'ton')
                                တန်
                            @endif ဈေးနှုန်းပြောင်းလဲမှုရှိပါက ပြင်ရန်
                            </p>
                            <div class="form-floating">
                                <input
                                    class="form-control @error('unit_price')
                                    is-invalid
                                @enderror"
                                    name="unit_price" value="{{ old('unit_price' , $buyerOrders[0]->expected_price_range) }}" id="floatingInput1"
                                    placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    ဈေးနှုန်းပြောင်းလဲမှုရှိပါက ပြင်ရန်
                                </label>
                                @error('unit_price')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                ထုတ်ပေးသည့်ရက်စွဲ
                            </label>
                            <div class="form-floating">
                                <input
                                    class="form-control @error('issued_at')
                                    is-invalid
                                @enderror"
                                    name="issued_at" value="{{ old('issued_at') }}" id="floatingInput1"
                                    placeholder="Event name" type="date" />
                                <label for="floatingInput1">
                                    ထုတ်ပေးသည့်ရက်စွဲ
                                </label>
                                @error('issued_at')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button class="btn btn-primary fw-normal text-white" type="submit">
                                ငွေတောင်းခံလွှာ အသစ်ဖန်တီးမည်
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div> --}}




        <div class="invoice-page-wrapper">

            <div class="card invoice-card p-20 mb-4">

                <div class="invoice-header">

                    <div class="invoice-header-icon">
                        <i class="fas fa-file-invoice-dollar"></i>
                    </div>

                    <div class="invoice-header-content">

                        <h3>
                            ငွေတောင်းခံလွှာ ဖန်တီးခြင်း
                        </h3>

                        <p>
                            အော်ဒါအတွက် ဈေးနှုန်းနှင့် ထုတ်ပေးသည့်ရက်စွဲကို ဖြည့်သွင်းပါ
                        </p>

                    </div>

                </div>


                <div class="row mt-3">

                    <div class="col-md-8 offset-md-2 col-lg-6 offset-lg-3">

                        <form action="{{ route('invoice#create') }}" method="post">

                            @csrf

                            <input type="hidden" name="buyer_order_id" value="{{ $buyerOrders[0]->id }}">


                            <!-- ==================================================
                                             Product / Order Information
                                        =================================================== -->

                            <div class="invoice-form-group">

                                <div class="order-info-box">

                                    <div class="order-info-text">

                                        <span class="order-info-icon">
                                            <i class="fas fa-seedling"></i>
                                        </span>

                                        {{ $buyerOrders[0]->crop_name }}
                                        သီးနှံ ၊
                                        {{ $buyerOrders[0]->quantity_required }}

                                        @if ($buyerOrders[0]->unit == 'basket')
                                            တင်း
                                        @elseif ($buyerOrders[0]->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($buyerOrders[0]->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($buyerOrders[0]->unit == 'ton')
                                            တန်
                                        @endif

                                        အတွက် တစ်

                                        @if ($buyerOrders[0]->unit == 'basket')
                                            တင်း
                                        @elseif ($buyerOrders[0]->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($buyerOrders[0]->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($buyerOrders[0]->unit == 'ton')
                                            တန်
                                        @endif

                                        ဈေးနှုန်းပြောင်းလဲမှုရှိပါက ပြင်ရန်

                                    </div>

                                </div>


                                <!-- ==================================================
                                                 Unit Price
                                            =================================================== -->

                                <div class="form-floating invoice-input-wrapper">

                                    <input class="form-control invoice-input @error('unit_price') is-invalid @enderror"
                                        name="unit_price"
                                        value="{{ old('unit_price', $buyerOrders[0]->expected_price_range) }}"
                                        id="floatingInput1" placeholder="ဈေးနှုန်း" type="text" />

                                    <i class="fas fa-money-bill-wave invoice-input-icon"></i>

                                    <label for="floatingInput1" class="invoice-floating-label">
                                        ဈေးနှုန်းပြောင်းလဲမှုရှိပါက ပြင်ရန်
                                    </label>

                                    @error('unit_price')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <!-- ==================================================
                                             Issued Date
                                        =================================================== -->

                            <div class="invoice-form-group">

                                <label class="invoice-label">

                                    <i class="fas fa-calendar-alt"></i>

                                    ထုတ်ပေးသည့်ရက်စွဲ

                                </label>

                                <div class="form-floating invoice-input-wrapper">

                                    <input class="form-control invoice-input @error('issued_at') is-invalid @enderror"
                                        name="issued_at" value="{{ old('issued_at') }}" id="floatingInput2"
                                        placeholder="ထုတ်ပေးသည့်ရက်စွဲ" type="date"
                                        min="{{ \Carbon\Carbon::parse($buyerOrders[0]->created_at)->format('Y-m-d') }}" />

                                    <i class="fas fa-calendar-check invoice-input-icon"></i>

                                    <label for="floatingInput2" class="invoice-floating-label">
                                        ထုတ်ပေးသည့်ရက်စွဲ
                                    </label>

                                    @error('issued_at')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <!-- ==================================================
                                             Submit
                                        =================================================== -->

                            <div class="d-flex justify-content-center invoice-submit-wrapper">

                                <button class="btn invoice-submit-btn" type="submit">

                                    <i class="fas fa-file-invoice"></i>

                                    ငွေတောင်းခံလွှာ အသစ်ဖန်တီးမည်

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection
