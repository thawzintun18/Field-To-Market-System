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
