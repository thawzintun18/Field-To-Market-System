@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">သီးနှံစိုက်ပျိုးမှု အသစ်ထည့်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer-crop#list') }}">သီးနှံစိုက်ပျိုးမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer-crop#directPage') }}">သီးနှံစိုက်ပျိုးမှုအသစ်ထည့်ခြင်း</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer-crop#list') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-8 offset-md-2">
                <div class="card ">
                    <div class="card-body">
                        <form action="{{ route('farmer-crop#create') }}" method="POST">
                            @csrf
                            <div class="row ">
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">စိုက်ပျိုးမည့် မြေဧက</label>
                                    <select name="farmer_id"
                                        class=" form-select @error('farmer_id')
                                        is-invalid
                                    @enderror"
                                        id="">
                                        <option value="">စိုက်ပျိုးမည့်မြေဧက ရွေးချယ်ပါ</option>
                                        @foreach ($farmer as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('farmer_id', $selected_farmer_id) == $item->id ? 'selected' : '' }}>
                                                {{ $item->farm_size_acre }} ဧက</option>
                                        @endforeach
                                    </select>
                                    @error('farmer_id')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">စိုက်ပျိုးမည့် သီးနှံ</label>
                                    <select name="crop_id"
                                        class=" form-select @error('crop_id')
                                        is-invalid
                                    @enderror"
                                        id="">
                                        <option value="">စိုက်ပျိုးမည့်သီးနှံ ရွေးချယ်ပါ</option>
                                        @foreach ($crop as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('farmer_id') == $item->id ? 'selected' : '' }}> {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('crop_id')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row ">
                                <div class="col-md-6 my-3">
                                    <label for="" class=" mb-2">စိုက်ပျိုးသည့်ရက်စွဲ</label>
                                    <input type="date" name="planting_date" value="{{ old('planting_date') }}"
                                        placeholder="စိုက်ပျိုးသည့်ရက်စွဲထည့်ရန်"
                                        class="form-control @error('planting_date')
                                    is-invalid
                                @enderror">
                                    @error('planting_date')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                                <div class="col-md-6 my-3" class=" mb-2">
                                    <label for="" class=" mb-2">ခန့်မှန်းရိတ်သိမ်းမည့်ရက်စွဲ</label>
                                    <input type="date" name="harvest_date" value="{{ old('harvest_date') }}"
                                        placeholder="ခန့်မှန်းရိတ်သိမ်းမည့်ရက်စွဲထည့်ရန်"
                                        class="form-control @error('harvest_date')
                                    is-invalid
                                @enderror">
                                    @error('harvest_date')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="d-flex justify-content-center">
                                <button class=" btn btn-info rounded-5 px-3">သီးနှံစိုက်ပျိုးမှု ထည့်သွင်းမည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> --}}
        <div class="crop-page-wrapper mb-3">

            <div class="row justify-content-center">

                <div class="col-xl-8 col-lg-9 col-md-10">

                    <div class="crop-create-card">

                        {{-- =====================================================
                    HEADER
                ====================================================== --}}

                        <div class="crop-header">

                            <div class="crop-header-icon">
                                <i class="fa-solid fa-seedling"></i>
                            </div>

                            <div>
                                <h4>
                                    သီးနှံစိုက်ပျိုးမှု ထည့်သွင်းရန်
                                </h4>

                                <p>
                                    မိမိလယ်ကွင်းတွင် စိုက်ပျိုးမည့် သီးနှံအချက်အလက်များ ထည့်သွင်းပါ
                                </p>
                            </div>

                        </div>

                        @if ($errors->has('estimated_harvest_date'))
                            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3"
                                role="alert">

                                <div class="d-flex align-items-center">
                                    <i class="fas fa-circle-exclamation fs-5 me-2"></i>

                                    <div>
                                        <strong>သတိပေးချက်!</strong>
                                        <div class="mt-1">
                                            {{ $errors->first('estimated_harvest_date') }}
                                        </div>
                                    </div>
                                </div>

                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                </button>
                            </div>
                        @endif


                        {{-- =====================================================
                    BODY
                ====================================================== --}}

                        <div class="crop-card-body">

                            <form action="{{ route('farmer-crop#create') }}" method="POST">

                                @csrf


                                {{-- =================================================
                            FARM + CROP
                        ================================================== --}}

                                @if (Auth::user()->phone == null &&
                                        Auth::user()->address == null &&
                                        Auth::user()->township == null &&
                                        Auth::user()->state_region == null)
                                    <div class="profile-complete-card my-3">

                                        <div class="profile-complete-content">

                                            <div class="profile-complete-left">

                                                {{-- Icon --}}
                                                <div class="profile-complete-icon">

                                                    <i class="fa-solid fa-user-pen"></i>

                                                </div>


                                                {{-- Text --}}
                                                <div class="profile-complete-text">

                                                    <p>
                                                        ကိုယ်ရေးအချက်အလက်များကို ပြည့်စုံအောင်ဖြည့်ပေးပါ
                                                    </p>

                                                    <span>
                                                        သင့်အကောင့်အချက်အလက်များကို ပြည့်စုံအောင် ဖြည့်သွင်းထားခြင်းဖြင့်
                                                        စနစ်ကို ပိုမိုကောင်းမွန်စွာ အသုံးပြုနိုင်ပါသည်။
                                                    </span>

                                                </div>

                                            </div>


                                            {{-- Button --}}
                                            <a href="{{ route('farmerProfile#edit') }}" class="profile-complete-btn">

                                                <i class="fa-solid fa-user-pen"></i>

                                                ကိုယ်ရေးအချက်အလက်ဖြည့်ရန်

                                                <i class="fa-solid fa-arrow-right"></i>

                                            </a>

                                        </div>

                                    </div>
                                @endif

                                {{-- <div class="">
                                    <p>ကိုယ်ရေးအချက်အလက်များကို ပြည့်စုံအောင်ဖြည့်ပေးပါ</p>
                                    <a href="{{ route('farmerProfile#edit') }}">ကိုယ်ရေးအချက်အလက်ဖြည့်ရန်</a>
                                </div> --}}

                                <div class="row">

                                    {{-- FARM --}}
                                    <div class="col-md-6">

                                        <div class="crop-form-group">

                                            <label class="crop-label">

                                                <i class="fa-solid fa-map"></i>

                                                စိုက်ပျိုးမည့် မြေဧက

                                            </label>


                                            <select name="farmer_id"
                                                class="crop-input crop-select
                                        @error('farmer_id') is-invalid @enderror"
                                                @if (Auth::user()->phone == null &&
                                                        Auth::user()->address == null &&
                                                        Auth::user()->township == null &&
                                                        Auth::user()->state_region == null) @disabled(true) @endif>

                                                <option value="">
                                                    စိုက်ပျိုးမည့် မြေဧက ရွေးချယ်ပါ
                                                </option>

                                                @foreach ($farmer as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ old('farmer_id', $selected_farmer_id) == $item->id ? 'selected' : '' }}>

                                                        {{ $item->farm_size_acre }} ဧက

                                                    </option>
                                                @endforeach

                                            </select>


                                            @error('farmer_id')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                        </div>

                                    </div>


                                    {{-- CROP --}}
                                    <div class="col-md-6">

                                        <div class="crop-form-group">

                                            <label class="crop-label">

                                                <i class="fa-solid fa-wheat-awn"></i>

                                                စိုက်ပျိုးမည့် သီးနှံ

                                            </label>


                                            <select name="crop_id"
                                                class="crop-input crop-select
                                        @error('crop_id') is-invalid @enderror"
                                                @if (Auth::user()->phone == null &&
                                                        Auth::user()->address == null &&
                                                        Auth::user()->township == null &&
                                                        Auth::user()->state_region == null) @disabled(true) @endif>

                                                <option value="">
                                                    စိုက်ပျိုးမည့် သီးနှံ ရွေးချယ်ပါ
                                                </option>

                                                @foreach ($crop as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ old('crop_id') == $item->id ? 'selected' : '' }}>

                                                        {{ $item->name }}

                                                    </option>
                                                @endforeach

                                            </select>


                                            @error('crop_id')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                        </div>

                                    </div>

                                </div>


                                {{-- =================================================
                            INFORMATION
                        ================================================== --}}

                                <div class="crop-info-box">

                                    <i class="fa-solid fa-circle-info"></i>

                                    <span>
                                        လယ်ကွင်းတစ်ခုကို ရွေးချယ်ပြီး သီးနှံအမျိုးအစားနှင့်
                                        စိုက်ပျိုးမည့်ရက်စွဲများကို ထည့်သွင်းပါ။
                                    </span>

                                </div>


                                {{-- =================================================
                            DATES
                        ================================================== --}}

                                <div class="row">

                                    {{-- PLANTING DATE --}}
                                    <div class="col-md-6">

                                        <div class="crop-form-group">

                                            <label class="crop-label">

                                                <i class="fa-solid fa-calendar-plus"></i>

                                                စိုက်ပျိုးသည့် ရက်စွဲ

                                            </label>


                                            <input type="date" name="planting_date" value="{{ old('planting_date') }}"
                                                class="crop-input
                                        @error('planting_date') is-invalid @enderror"
                                                @if (Auth::user()->phone == null &&
                                                        Auth::user()->address == null &&
                                                        Auth::user()->township == null &&
                                                        Auth::user()->state_region == null) @disabled(true) @endif>


                                            @error('planting_date')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                        </div>

                                    </div>


                                    {{-- HARVEST DATE --}}
                                    <div class="col-md-6">

                                        <div class="crop-form-group">

                                            <label class="crop-label">

                                                <i class="fa-solid fa-calendar-check"></i>

                                                ခန့်မှန်း ရိတ်သိမ်းမည့် ရက်စွဲ

                                            </label>


                                            <input type="date" name="harvest_date" value="{{ old('harvest_date') }}"
                                                class="crop-input
                                        @error('harvest_date') is-invalid @enderror"
                                                @if (Auth::user()->phone == null &&
                                                        Auth::user()->address == null &&
                                                        Auth::user()->township == null &&
                                                        Auth::user()->state_region == null) @disabled(true) @endif>


                                            @error('harvest_date')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror

                                        </div>

                                    </div>

                                </div>


                                {{-- =================================================
                            SUBMIT
                        ================================================== --}}

                                <div class="d-flex justify-content-center mt-2">

                                    <button type="submit" class="crop-submit-btn">

                                        <i class="fa-solid fa-seedling"></i>

                                        သီးနှံစိုက်ပျိုးမှု ထည့်သွင်းမည်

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
