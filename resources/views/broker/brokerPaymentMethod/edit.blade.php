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

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <div class="row mt-3">
                <div class="row">
                    <div class="col-md-6 offset-md-3 col-10 offset-1">
                        <form action="{{ route('brokerPaymentMethod#update' , $brokerPayment->id) }}" method="post">
                            @csrf

                            {{-- <input type="hidden" name="purchase_id" value="{{ $purchase->id }}"> --}}
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    ငွေလက်ခံနည်းလမ်း
                                </label>
                                <div class="form-floating">
                                    <select name="method_type" id="method_type"
                                        class="form-select form-control @error('method_type')
                                    is-invalid
                                @enderror"
                                        id="floatingSelect7" aria-label="Floating label select example">
                                        <option value="">ငွေလက်ခံနည်းလမ်း ရွေးချယ်ပါ</option>
                                        <option value="KBZ Pay" {{ old('method_type' , $brokerPayment->method_type) == 'KBZ Pay' ? 'selected' : '' }}>KBZ
                                            Pay
                                        </option>
                                        <option value="Wave Pay" {{ old('method_type' , $brokerPayment->method_type) == 'Wave Pay' ? 'selected' : '' }}>Wave
                                            Pay
                                        </option>
                                        <option value="AYA Pay" {{ old('method_type' , $brokerPayment->method_type) == 'AYA Pay' ? 'selected' : '' }}>AYA
                                            Pay
                                        </option>
                                        <option value="Yoma Bank" {{ old('method_type' , $brokerPayment->method_type) == 'Yoma Bank' ? 'selected' : '' }}>
                                            Yoma Bank
                                        </option>
                                        <option value="CB Bank" {{ old('method_type' , $brokerPayment->method_type) == 'CB Bank' ? 'selected' : '' }}>CB
                                            Bank
                                        </option>
                                    </select>
                                    <label for="floatingSelect7">
                                        ဂိုဒေါင်အမည်ထည့်ရန်
                                    </label>
                                    @error('method_type')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    အကောင့်အမည်
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('account_name')
                                    is-invalid
                                @enderror"
                                        name="account_name" value="{{ old('account_name' , $brokerPayment->account_name) }}" id="floatingInput1"
                                        placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        အကောင့်အမည်ထည့်ရန်
                                    </label>
                                    @error('account_name')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    အကောင့်နံပါတ်
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('account_number')
                                    is-invalid
                                @enderror"
                                        name="account_number" value="{{ old('account_number' , $brokerPayment->account_number) }}" id="floatingInput1"
                                        placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        အကောင့်နံပါတ်ထည့်ရန်
                                    </label>
                                    @error('account_number')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-center">
                                <button id="submitBtn" class="btn btn-primary fw-normal text-white" type="submit">
                                    ငွေလက်ခံအကောင့် ပြင်ဆင်မည်
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

