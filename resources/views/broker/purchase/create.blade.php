@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                သီးနှံဝယ်ယူမှု စာရင်းသွင်းရန်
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
                        <a href="{{ route('purchase_request#list') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                ဝယ်ယူတောင်းဆိုချက်များ
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            သီးနှံဝယ်ယူမှု စာရင်းသွင်းရန်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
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
                @endif တွင်
                {{ $farmer_crop[0]->requested_quantity }}
                @if ($farmer_crop[0]->unit == 'basket')
                    တင်း
                @elseif ($farmer_crop[0]->unit == 'viss')
                    ပိဿာ
                @elseif ($farmer_crop[0]->unit == 'kg')
                    ကီလိုဂရမ်
                @elseif ($farmer_crop[0]->unit == 'ton')
                    တန်
                @endif ၀ယ်ယူရန် စာရင်းသွင်းမည်။
            </h3>
            <div class="row mt-3">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('purchase#create') }}" method="post">
                        @csrf

                        <input type="hidden" name="farmer_crop_id" value="{{ $farmer_crop[0]->id }}">
                        <input type="hidden" name="purchase_request_id" value="{{ $farmer_crop[0]->purchase_request_id }}">
                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                စုစုပေါင်း အလေးချိန်
                            </label>
                            <div class="form-floating">
                                <input
                                    class="form-control @error('total_gross_weight')
                                    is-invalid
                                @enderror"
                                    name="total_gross_weight" value="{{ old('total_gross_weight') }}" id="floatingInput1"
                                    placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    စုစုပေါင်း အလေးချိန်
                                </label>
                                @error('total_gross_weight')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                လျော့ချအလေးချိန်
                            </label>
                            <div class="form-floating">
                                <input
                                    class="form-control @error('total_deduction')
                                    is-invalid
                                @enderror"
                                    name="total_deduction" value="{{ old('total_deduction') }}" id="floatingInput1"
                                    placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    လျော့ချအလေးချိန်
                                </label>
                                @error('total_deduction')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                တစ်
                                @if ($farmer_crop[0]->unit == 'basket')
                                    တင်း
                                @elseif ($farmer_crop[0]->unit == 'viss')
                                    ပိဿာ
                                @elseif ($farmer_crop[0]->unit == 'kg')
                                    ကီလိုဂရမ်
                                @elseif ($farmer_crop[0]->unit == 'ton')
                                    တန်
                                @endif
                                လျှင် ဈေးနှုန်း
                            </label>
                            <div class="form-floating">
                                <input
                                    class="form-control @error('price_per_unit')
                                    is-invalid
                                @enderror"
                                    name="price_per_unit" value="{{ old('price_per_unit') }}" id="floatingInput1"
                                    placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    တစ်
                                    @if ($farmer_crop[0]->unit == 'basket')
                                        တင်း
                                    @elseif ($farmer_crop[0]->unit == 'viss')
                                        ပိဿာ
                                    @elseif ($farmer_crop[0]->unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($farmer_crop[0]->unit == 'ton')
                                        တန်
                                    @endif
                                    လျှင် ဈေးနှုန်း
                                </label>
                                @error('price_per_unit')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                ဝယ်ယူသည့် ရက်စွဲ
                            </label>
                            <div class="form-floating">
                                <input
                                    class="form-control @error('purchased_at')
                                    is-invalid
                                @enderror"
                                    name="purchased_at" value="{{ old('purchased_at') }}" id="floatingInput1"
                                    placeholder="Event name" type="date" />
                                <label for="floatingInput1">
                                    ဝယ်ယူသည့် ရက်စွဲ
                                </label>
                                @error('purchased_at')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button class="btn btn-primary fw-normal text-white" type="submit">
                                ဝယ်ယူမှု စာရင်းသွင်းမည်
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
