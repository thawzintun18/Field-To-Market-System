@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">သီးနှံစိုက်ပျိုးမှု အချက်အလက်များ ပြင်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer-crop#list') }}">သီးနှံစိုက်ပျိုးမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer-crop#edit', $farmer_crop[0]->id) }}">အချက်အလက်ပြင်ဆင်ရန်</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer-crop#list') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-6 offset-md-3">
                <div class="card ">
                    <div class="card-body">
                        <form action="{{ route('farmer-crop#update' , $farmer_crop[0]->id) }}" method="POST">
                            @csrf

                            <div class="my-3">
                                <label for="" class=" mb-2">စိုက်ပျိုးထားသော သီးနှံ</label>
                                <select name="crop_id"
                                    class=" form-select @error('crop_id')
                                        is-invalid
                                    @enderror"
                                    id="">
                                    <option value="">စိုက်ပျိုးထားသောသီးနှံ ရွေးချယ်ပါ</option>
                                    @foreach ($crop as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('farmer_id', $farmer_crop[0]->crop_id) == $item->id ? 'selected' : '' }}>
                                            {{ $item->name }} </option>
                                    @endforeach
                                </select>
                                @error('crop_id')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="my-3">
                                <label for="" class=" mb-2">စိုက်ပျိုးသည့်ရက်စွဲ</label>
                                <input type="date" name="planting_date"
                                    value="{{ old('planting_date', $farmer_crop[0]->planting_date) }}"
                                    placeholder="စိုက်ပျိုးသည့်ရက်စွဲထည့်ရန်"
                                    class="form-control @error('planting_date')
                                    is-invalid
                                @enderror">
                                @error('planting_date')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="my-3">
                                <label for="" class=" mb-2">ခန့်မှန်းရိတ်သိမ်းမည့်ရက်စွဲ</label>
                                <input type="date" name="harvest_date"
                                    value="{{ old('harvest_date', $farmer_crop[0]->estimated_harvest_date) }}"
                                    placeholder="ခန့်မှန်းရိတ်သိမ်းမည့်ရက်စွဲထည့်ရန်"
                                    class="form-control @error('harvest_date')
                                    is-invalid
                                @enderror">
                                @error('harvest_date')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-center">
                                <button class=" btn btn-info rounded-5 px-3">အချက်အလက် ပြောင်းလဲမည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="crop-edit-wrapper">

            <div class="crop-edit-container">

                <div class="crop-edit-card">

                    {{-- TOP LINE --}}
                    <div class="crop-top-line"></div>


                    {{-- =====================================================
                 HEADER
            ====================================================== --}}

                    <div class="crop-header">

                        <div class="crop-header-flex">

                            <div class="crop-header-icon">

                                <i class="fa-solid fa-seedling"></i>

                            </div>

                            <div>

                                <h4>
                                    စိုက်ပျိုးသီးနှံ အချက်အလက်ပြင်ဆင်ခြင်း
                                </h4>

                                <p>
                                    စိုက်ပျိုးထားသော သီးနှံအချက်အလက်များကို
                                    ပြင်ဆင်နိုင်ပါသည်။
                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- =====================================================
                 BODY
            ====================================================== --}}

                    <div class="crop-body">

                        <form action="{{ route('farmer-crop#update', $farmer_crop[0]->id) }}" method="POST">

                            @csrf


                            {{-- =================================================
                            CROP
                            ================================================== --}}

                            <div class="crop-field">

                                <label class="crop-label">

                                    <i class="fa-solid fa-wheat-awn"></i>

                                    စိုက်ပျိုးထားသော သီးနှံ

                                </label>

                                @if (!is_null($farmer_crop[0]->total_quantity))
                                    <div class="input-icon-wrapper">

                                        <i class="fa-solid fa-leaf"></i>

                                        {{-- <select name="crop_id" class="crop-select @error('crop_id') is-invalid @enderror">

                                            <option value="">
                                                စိုက်ပျိုးထားသော သီးနှံ ရွေးချယ်ပါ
                                            </option>

                                            @foreach ($crop as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ old('crop_id', $farmer_crop[0]->crop_id) == $item->id ? 'selected' : '' }}>

                                                    {{ $item->name }}

                                                </option>
                                            @endforeach

                                        </select> --}}

                                        <input type="text" name="crop_id" value="{{ $farmer_crop[0]->name }}"
                                            class="crop-input @error('crop_id') is-invalid @enderror" disabled>

                                        <input type="hidden" name="crop_id"
                                            value="{{ old('crop_id', $farmer_crop[0]->crop_id) }}"
                                            class="crop-input @error('crop_id') is-invalid @enderror">

                                    </div>
                                @else
                                    <div class="input-icon-wrapper">

                                        <i class="fa-solid fa-leaf"></i>

                                        <select name="crop_id" class="crop-select @error('crop_id') is-invalid @enderror">

                                            <option value="">
                                                စိုက်ပျိုးထားသော သီးနှံ ရွေးချယ်ပါ
                                            </option>

                                            @foreach ($crop as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ old('crop_id', $farmer_crop[0]->crop_id) == $item->id ? 'selected' : '' }}>

                                                    {{ $item->name }}

                                                </option>
                                            @endforeach

                                        </select>

                                    </div>
                                @endif



                                @error('crop_id')
                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>
                                @enderror

                            </div>


                            {{-- =================================================
                         PLANTING DATE
                    ================================================== --}}

                            <div class="crop-field">

                                <label class="crop-label">

                                    <i class="fa-solid fa-calendar-days"></i>

                                    စိုက်ပျိုးသည့်ရက်စွဲ

                                </label>

                                <div class="input-icon-wrapper">

                                    <i class="fa-solid fa-calendar-plus"></i>

                                    <input type="date" name="planting_date"
                                        value="{{ old('planting_date', $farmer_crop[0]->planting_date) }}"
                                        class="crop-input @error('planting_date') is-invalid @enderror">

                                </div>

                                @error('planting_date')
                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>
                                @enderror

                            </div>


                            {{-- =================================================
                         ESTIMATED HARVEST DATE
                    ================================================== --}}

                            <div class="crop-field">

                                <label class="crop-label">

                                    <i class="fa-solid fa-calendar-check"></i>

                                    ခန့်မှန်းရိတ်သိမ်းမည့်ရက်စွဲ

                                </label>

                                <div class="input-icon-wrapper">

                                    <i class="fa-solid fa-calendar-days"></i>

                                    <input type="date" name="harvest_date"
                                        value="{{ old('harvest_date', $farmer_crop[0]->estimated_harvest_date) }}"
                                        class="crop-input @error('harvest_date') is-invalid @enderror">

                                </div>

                                @error('harvest_date')
                                    <div class="invalid-feedback">

                                        {{ $message }}

                                    </div>
                                @enderror

                            </div>


                            {{-- =================================================
                         TOTAL QUANTITY
                    ================================================== --}}

                            <div class="crop-field">

                                <label class="crop-label">

                                    <i class="fa-solid fa-weight-scale"></i>

                                    စုစုပေါင်း ထွက်ရှိသည့်ပမာဏ

                                </label>


                                @if (!is_null($farmer_crop[0]->total_quantity))
                                    {{-- =========================================
                                 QUANTITY AVAILABLE
                            ========================================== --}}

                                    <div class="input-icon-wrapper">

                                        <i class="fa-solid fa-boxes-stacked"></i>

                                        <input type="number" step="0.01" min="0" name="total_quantity"
                                            value="{{ old('total_quantity', $farmer_crop[0]->total_quantity) }}"
                                            class="crop-input @error('total_quantity') is-invalid @enderror"
                                            placeholder="စုစုပေါင်း ထွက်ရှိသည့်ပမာဏ ထည့်ပါ">

                                    </div>


                                    <div class="quantity-status ready">

                                        <i class="fa-solid fa-circle-check"></i>

                                        <span>
                                            သီးနှံရိတ်သိမ်းပြီးဖြစ်သောကြောင့်
                                            ထွက်ရှိပမာဏကို ပြင်ဆင်နိုင်ပါသည်။
                                        </span>

                                    </div>
                                @else
                                    {{-- =========================================
                                    QUANTITY NOT AVAILABLE
                                    ========================================== --}}

                                    <div class="quantity-disabled">

                                        <div class="input-icon-wrapper">

                                            <i class="fa-solid fa-lock"></i>

                                            <input type="number" name="total_quantity" class="crop-input"
                                                placeholder="ရိတ်သိမ်းပြီးမှ ထည့်သွင်းနိုင်ပါသည်" disabled>

                                        </div>

                                    </div>


                                    <div class="quantity-status waiting">

                                        <i class="fa-solid fa-clock"></i>

                                        <span>
                                            သီးနှံ မရိတ်သိမ်းရသေးသဖြင့်
                                            စုစုပေါင်းထွက်ရှိမှုပမာဏကို
                                            ပြင်ဆင်၍မရသေးပါ။
                                        </span>

                                    </div>
                                @endif


                                @error('total_quantity')
                                    <div class="invalid-feedback d-block">

                                        {{ $message }}

                                    </div>
                                @enderror

                            </div>


                            {{-- =================================================
                         UPDATE BUTTON
                    ================================================== --}}

                            <div class="crop-button-area">

                                <button type="submit" class="crop-update-btn">

                                    <i class="fa-solid fa-floppy-disk me-2"></i>

                                    အချက်အလက် ပြောင်းလဲမည်

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
