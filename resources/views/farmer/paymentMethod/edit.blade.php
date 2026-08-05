@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ငွေပေးချေမှူစနစ်များ ပြင်ဆင်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#dashboard') }}">ပင်မစာမျက်နှာ</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer#paymentPage') }}">ငွေပေးချေမှူစနစ်များ</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer#paymentList') }}" class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col-md-8 offset-md-2">
                <div class="card ">
                    <div class="card-body">

                        <form action="{{ route('farmer#updatePayment', $payments->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="id" value="{{$payments->id}}">
                            <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">အကောင့်အမျိုးအစား</label>
                                    <input type="text" name="accType" value="{{ old('accType', $payments->method_type ) }}" placeholder="အကောင့်အမျိုးအစားထည့်ပါ"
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
                                    <input type="text" name="accName" value="{{ old('accName', $payments->account_name ) }}" placeholder="အကောင့်အမည်ထည့်ပါ"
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
                                    <input type="text" name="accNumber" value="{{ old('accNumber', $payments->account_number ) }}" placeholder="အကောင့်နံပါတ်ထည့်ပါ"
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
        </div>
    </div>
@endsection
