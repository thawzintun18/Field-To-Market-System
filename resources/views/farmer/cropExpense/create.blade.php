@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <h3 class=" fw-bold ">သီးနှံများ ထပ်ထည့်နိုင်ပါသည်</h3>
            <div class=" d-flex justify-content-end mt-1">
                <a href="{{ route('farmer#list') }}" class=" btn btn-success rounded-5 px-5">နောက်သို့</a>
            </div>
        </div>

        <div class="row my-3">
            <div class="col-md-8 offset-md-2">
                <div class="card ">
                    <div class="card-body">

                        <form action="{{ route('farmer#createCropExpense') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">စိုက်ခင်းအမည်</label>
                                    <input type="text" name="cropName" value="{{ old('cropName') }}"
                                        placeholder="သီနှံအမည်ထည့်ပါ"
                                        class="form-control @error('cropName')
                                    is-invalid
                                @enderror">
                                    @error('cropName')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div> --}}

                            <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">ကုန်ကျစရိတ်အမျိုးအစား</label>
                                    <input type="text" name="expenseType" value="{{ old('expenseType') }}"
                                        placeholder="ကုန်ကျစရိတ်အမျိုးအစားထည့်ရန်"
                                        class="form-control @error('expenseType')
                                    is-invalid
                                @enderror">
                                    @error('expenseType')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">အသေးစိတ်</label>
                                    <textarea name="description"
                                        class=" form-control w-100 @error('description')
                                    is-invalid
                                @enderror"
                                        rows="5" placeholder="အသေးစိတ်ထည့်ရန်">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">ကုန်ကျငွေ</label>
                                    <input type="numeric" name="amount" value="{{ old('amount') }}"
                                        placeholder="ကုန်ကျငွေထည့်ရန်"
                                        class="form-control @error('amount')
                                    is-invalid
                                @enderror">
                                    @error('amount')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">ကုန်ကျသည့်နေ့</label>
                                    <input type="date" name="date" value="{{ old('date') }}"
                                        placeholder="ကုန်ကျသည့်နေ့ထည့်ရန်"
                                        class="form-control @error('date')
                                    is-invalid
                                @enderror">
                                    @error('date')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">ပြေစာပုံ</label>
                                    <input type="file" name="receiptImage" value="{{ old('receiptImage') }}"
                                        accept="image/*" placeholder="ပြေစာပုံထည့်ရန်"
                                        class="form-control @error('receiptImage')
                                    is-invalid
                                @enderror"
                                        onchange="loadFile(event)">
                                    @error('receiptImage')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-center my-3">
                                <img src="" id="output" class=" rounded" style="display: none;" width="230px"
                                    height="200px" alt="">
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
