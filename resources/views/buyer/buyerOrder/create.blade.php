@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ဝယ်ယူအော်ဒါတင်ရန် </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#brokerList') }}"
                            class=" text-decoration-none">အဝယ်ဒိုင်စာရင်း</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#warehouseList', $warehouse_id) }}"
                            class=" text-decoration-none">ဂိုဒေါင်စာရင်း</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#batchList', $warehouse_id) }}"
                            class=" text-decoration-none">Batch စာရင်း</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ဝယ်ယူအော်ဒါတင်ရန်</li>
                </ol>
            </nav>
        </div>
        <hr>

        <div class="row">
            <div class="col-md-6 offset-md-3 ">
                <div class="card">
                    <div class="card-body">
                        <form action="{{ route('buyer-order#create') }}" method="POST">
                            @csrf

                            <input type="hidden" name="broker_id" value="{{ $broker_id }}">
                            <input type="hidden" name="batch_id" value="{{ $batch_id }}">
                            <div class="form-group">
                                <label for="exampleInputUsername1">သီးနှံအမျိုးအစား</label>
                                <select name="crop_id" class=" form-select @error('crop_id')
                                    is-invalid
                                @enderror" id="">
                                    <option value="">သီးနှံအမျိုးအစားရွေးချယ်ပါ</option>
                                    @foreach ($crop_name as $item)
                                        <option value="{{ $item->crop_id }}"
                                            {{ old('crop_id') == $item->crop_id ? 'selected' : '' }}>{{ $item->crop_name }}</option>
                                    @endforeach
                                </select>
                                @error('crop_id')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">လိုအပ်သော အရေအတွက်</label>
                                <input type="text" name="quantity_required" value="{{ old('quantity_required') }}"
                                    class="form-control @error('quantity_required')
                                    is-invalid
                                @enderror"
                                    id="exampleInputUsername1" placeholder="လိုအပ်သော အရေအတွက်ထည့်ရန်">
                                @error('quantity_required')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">မျှော်မှန်းဈေးနှုန်း(တစ်ယူနစ်ဈေးနှုန်း)</label>
                                <input type="text" name="expected_price_range" value="{{ old('expected_price_range') }}"
                                    class="form-control @error('expected_price_range')
                                    is-invalid
                                @enderror"
                                    id="exampleInputUsername1" placeholder="မျှော်မှန်းဈေးနှုန်းထည့်ရန်">
                                @error('expected_price_range')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">အလေးချိန်ယူနစ်</label>
                                <select name="unit"
                                    class=" form-select @error('unit')
                                        is-invalid
                                    @enderror"
                                    id="">
                                    <option value="">ယူနစ် ရွေးချယ်ပါ</option>
                                    <option value="basket" {{ old('unit') == 'basket' ? 'selected' : '' }}>တင်း</option>
                                    <option value="viss" {{ old('unit') == 'viss' ? 'selected' : '' }}>ပိဿာ</option>
                                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>ကီလိုဂရမ်</option>
                                    <option value="ton" {{ old('unit') == 'ton' ? 'selected' : '' }}>တန်</option>
                                </select>
                                @error('unit')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">လိုအပ်သော အရည်အသွေးသတ်မှတ်ချက်</label>
                                <select name="grade_name" id="grade_name"
                                    class="form-select form-control @error('grade_name')
                                    is-invalid
                                @enderror"
                                    id="floatingSelect7" aria-label="Floating label select example">
                                    <option value="">အရည်အသွေးအဆင့်ရွေးချယ်ပါ</option>
                                    <option value="A" {{ old('grade_name') == 'A' ? 'selected' : '' }}>Grade A
                                    </option>
                                    <option value="B" {{ old('grade_name') == 'B' ? 'selected' : '' }}>Grade B
                                    </option>
                                    <option value="C" {{ old('grade_name') == 'C' ? 'selected' : '' }}>Grade C
                                    </option>
                                </select>
                                @error('grade_name')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">ပိုဆောင်ရမည့်မြို့</label>
                                <input type="text" name="delivery_city" value="{{ old('delivery_city') }}"
                                    class="form-control @error('delivery_city')
                                    is-invalid
                                @enderror"
                                    id="exampleInputUsername1" placeholder="မျှော်မှန်းဈေးနှုန်းထည့်ရန်">
                                @error('delivery_city')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">ပို့ဆောင်ရမည့် နေရာ</label>
                                <textarea name="delivery_location"
                                    class=" form-select @error('delivery_location')
                                    is-invalid
                                @enderror"
                                    id="" cols="30" rows="5" placeholder="ပို့ဆောင်ရမည့် နေရာထည့်ရန်">{{ old('delivery_location') }}</textarea>
                                @error('delivery_location')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="exampleInputUsername1">လိုအပ်သည့် နေ့ရက်</label>
                                <input type="date" name="needed_by_date" value="needed_by_date"
                                    class="form-control @error('needed_by_date')
                                    is-invalid
                                @enderror"
                                    id="exampleInputUsername1" placeholder="လိုအပ်သည့် နေ့ရက်ထည့်ရန်">
                                @error('needed_by_date')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <button class="btn btn-gradient-primary btn-rounded w-100 py-3">ဝယ်ယူအော်ဒါတင်မည်</button>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
