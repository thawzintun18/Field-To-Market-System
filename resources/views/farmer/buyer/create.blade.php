@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ဝယ်ယူသူအဖြစ် မှတ်ပုံတင်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#dashboard') }}">ပင်မစာမျက်နှာ</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('buyer#directPage') }}">ဝယ်ယူသူ မှတ်ပုံတင်ခြင်း</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer#dashboard') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col-md-6 offset-md-3">
                <div class="card ">
                    <div class="card-body">
                        <form action="{{ route('buyer#create') }}" method="POST">
                            @csrf

                            <div class=" my-3">
                                <label for="" class=" mb-2">လုပ်ငန်းအမည်</label>
                                <input type="text" name="business_name" value="{{ old('business_name') }}"
                                    placeholder="လုပ်ငန်းအမည်ထည့်ရန်"
                                    class="form-control @error('business_name')
                                    is-invalid
                                @enderror">
                                @error('business_name')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">လုပ်ငန်းလိုင်စင်အမှတ်</label>
                                <input type="text" name="license_no" value="{{ old('license_no') }}"
                                    placeholder="လုပ်ငန်းလိုင်စင်အမှတ်ထည့်ရန်"
                                    class="form-control @error('license_no')
                                    is-invalid
                                @enderror">
                                @error('license_no')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">ဆက်သွယ်ရန်ဖုန်းနံပါတ်</label>
                                <input type="text" name="phone" value="{{ old('phone') }}"
                                    placeholder="ဆက်သွယ်ရန်ဖုန်းနံပါတ်ထည့်ရန်"
                                    class="form-control @error('phone')
                                    is-invalid
                                @enderror">
                                @error('phone')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">လိပ်စာ</label>
                                <textarea name="address"
                                    class=" form-control w-100 @error('address')
                                    is-invalid
                                @enderror"
                                    rows="5" placeholder="လိပ်စာထည့်ရန်">{{ old('address') }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">နေထိုင်သည့်မြို့</label>
                                <input type="text" name="city" value="{{ old('city') }}"
                                    placeholder="နေထိုင်သည့်မြို့ထည့်ရန်"
                                    class="form-control @error('city')
                                    is-invalid
                                @enderror">
                                @error('city')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">မြို့နယ်</label>
                                <input type="text" name="township" value="{{ old('township') }}"
                                    placeholder="မြို့နယ်ထည့်ရန်"
                                    class="form-control @error('township')
                                    is-invalid
                                @enderror">
                                @error('township')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-center">
                                <button class=" btn btn-info rounded-5 px-3">ဝယ်ယူသူအဖြစ် မှတ်ပုံတင်မည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
