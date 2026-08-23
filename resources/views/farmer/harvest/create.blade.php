@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ရိတ်သိမ်းမှု အသစ်ထည့်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer-crop#list') }}">သီးနှံစိုက်ပျိုးမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('harvest#list', $farmer_crop_id) }}">ရိတ်သိမ်းမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('harvest#directPage', $farmer_crop_id) }}">ရိတ်သိမ်းမှုအသစ်ထည့်ခြင်း</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('harvest#list', $farmer_crop_id) }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-6 offset-md-3">
                <div class="card ">
                    <div class="card-body">
                        <form action="{{ route('harvest#create', $farmer_crop_id) }}" method="POST">
                            @csrf

                            <input type="hidden" name="farmer_crop_id"
                                value="{{ old('farmer_crop_id', $farmer_crop_id) }}">

                            <div class=" my-3">
                                <label for="" class=" mb-2">ရိတ်သိမ်းသည့်ရက်စွဲ</label>
                                <input type="date" name="harvest_date" value="{{ old('harvest_date') }}"
                                    placeholder="ရိတ်သိမ်းသည့်ရက်စွဲထည့်ရန်"
                                    class="form-control @error('harvest_date')
                                    is-invalid
                                @enderror">
                                @error('harvest_date')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">ရိတ်သိမ်းရရှိသည့် အရေအတွက်</label>
                                <input type="text" name="qty" value="{{ old('qty') }}"
                                    placeholder="အရေအတွက်ထည့်ရန်"
                                    class="form-control @error('qty')
                                    is-invalid
                                @enderror">
                                @error('qty')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            @if (!$harvest)
                                <div class=" my-3">
                                    <label for="" class=" mb-2">ယူနစ်</label>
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
                            @else
                                <div class="my-3">
                                    <label class="mb-2">ရွေးချယ်ပြီးသော ယူနစ်</label>

                                    <input type="text" class="form-control"
                                        value="@if ($harvest->unit == 'basket') တင်း
                                                    @elseif ($harvest->unit == 'viss')
                                                        ပိဿာ
                                                    @elseif ($harvest->unit == 'kg')
                                                        ကီလိုဂရမ်
                                                    @elseif ($harvest->unit == 'ton')
                                                        တန် @endif"
                                        disabled>

                                    <input type="hidden" name="unit" value="{{ $harvest->unit }}">
                                </div>
                            @endif

                            <div class=" my-3">
                                <label for="" class=" mb-2">မှတ်ချက်</label>
                                <textarea name="note"
                                    class=" form-control w-100 @error('note')
                                    is-invalid
                                @enderror"
                                    rows="5" placeholder="မှတ်ချက်ထည့်ရန်">{{ old('note') }}</textarea>
                                @error('note')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-center">
                                <button class=" btn btn-info rounded-5 px-3">ရိတ်သိမ်းမှု ထည့်သွင်းမည်</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div> --}}

        <div class="harvest-page">

            <div class="container">

                <div class="row justify-content-center">

                    <div class="col-lg-7 col-md-9">

                        <div class="harvest-card">

                            {{-- =================================================
                         TOP BAR
                    ================================================== --}}

                            <div class="harvest-top-bar"></div>


                            {{-- =================================================
                         HEADER
                    ================================================== --}}

                            <div class="harvest-header">

                                <div class="harvest-header-content">

                                    <div class="harvest-icon">

                                        <i class="fa-solid fa-wheat-awn"></i>

                                    </div>

                                    <div>

                                        <h4>
                                            သီးနှံ ရိတ်သိမ်းခြင်း
                                        </h4>

                                        <p class=" text-white">
                                            စိုက်ပျိုးထားသော သီးနှံကို
                                            ရိတ်သိမ်းပြီး ထွက်ရှိမှုပမာဏကို
                                            မှတ်တမ်းတင်ပါ။
                                        </p>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                         BODY
                    ================================================== --}}

                            <div class="harvest-body">

                                <form action="{{ route('harvest#create', $farmer_crop_id) }}" method="POST">

                                    @csrf


                                    {{-- =================================================
                                 FARMER CROP ID
                            ================================================== --}}

                                    <input type="hidden" name="farmer_crop_id"
                                        value="{{ old('farmer_crop_id', $farmer_crop_id) }}">


                                    {{-- =================================================
                                 HARVEST DATE
                            ================================================== --}}

                                    <div class="harvest-field">

                                        <label class="harvest-label">

                                            <i class="fa-solid fa-calendar-check"></i>

                                            ရိတ်သိမ်းသည့်ရက်စွဲ

                                        </label>

                                        <div class="harvest-input-wrapper">

                                            <i class="fa-solid fa-calendar-days"></i>

                                            <input type="date" name="harvest_date" value="{{ old('harvest_date') }}"
                                                class="harvest-input @error('harvest_date') is-invalid @enderror">

                                        </div>

                                        @error('harvest_date')
                                            <div class="invalid-feedback">

                                                {{ $message }}

                                            </div>
                                        @enderror

                                    </div>


                                    {{-- =================================================
                                 QUANTITY
                            ================================================== --}}

                                    <div class="harvest-field">

                                        <label class="harvest-label">

                                            <i class="fa-solid fa-weight-scale"></i>

                                            ရိတ်သိမ်းရရှိသည့် အရေအတွက်

                                        </label>

                                        <div class="harvest-input-wrapper">

                                            <i class="fa-solid fa-boxes-stacked"></i>

                                            <input type="number" name="qty" min="0" step="0.01"
                                                value="{{ old('qty') }}" placeholder="ရိတ်သိမ်းရရှိသည့် အရေအတွက်ထည့်ရန်"
                                                class="harvest-input @error('qty') is-invalid @enderror">

                                        </div>

                                        @error('qty')
                                            <div class="invalid-feedback">

                                                {{ $message }}

                                            </div>
                                        @enderror

                                    </div>


                                    {{-- =================================================
                                 UNIT
                            ================================================== --}}

                                    @if (!$harvest)
                                        {{-- =============================================
                                     NEW UNIT
                                ============================================== --}}

                                        <div class="harvest-field">

                                            <label class="harvest-label">

                                                <i class="fa-solid fa-scale-balanced"></i>

                                                ယူနစ်

                                            </label>

                                            <div class="harvest-input-wrapper">

                                                <i class="fa-solid fa-list"></i>

                                                <select name="unit"
                                                    class="harvest-select @error('unit') is-invalid @enderror">

                                                    <option value="">
                                                        ယူနစ် ရွေးချယ်ပါ
                                                    </option>

                                                    <option value="basket" {{ old('unit') == 'basket' ? 'selected' : '' }}>

                                                        တင်း

                                                    </option>

                                                    <option value="viss" {{ old('unit') == 'viss' ? 'selected' : '' }}>

                                                        ပိဿာ

                                                    </option>

                                                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>

                                                        ကီလိုဂရမ်

                                                    </option>

                                                    <option value="ton" {{ old('unit') == 'ton' ? 'selected' : '' }}>

                                                        တန်

                                                    </option>

                                                </select>

                                            </div>

                                            @error('unit')
                                                <div class="invalid-feedback">

                                                    {{ $message }}

                                                </div>
                                            @enderror

                                        </div>
                                    @else
                                        {{-- =============================================
                                     EXISTING UNIT
                                ============================================== --}}

                                        <div class="harvest-field">

                                            <label class="harvest-label">

                                                <i class="fa-solid fa-circle-check"></i>

                                                ရွေးချယ်ပြီးသော ယူနစ်

                                            </label>


                                            @php

                                                $unitName = match ($harvest->unit) {
                                                    'basket' => 'တင်း',

                                                    'viss' => 'ပိဿာ',

                                                    'kg' => 'ကီလိုဂရမ်',

                                                    'ton' => 'တန်',

                                                    default => 'ယူနစ် မသတ်မှတ်ရသေးပါ',
                                                };

                                            @endphp


                                            <div class="selected-unit-box">

                                                <i class="fa-solid fa-scale-balanced unit-icon"></i>

                                                <input type="text" class="harvest-input selected-unit-input"
                                                    value="{{ $unitName }}" disabled>

                                            </div>


                                            <div class="unit-badge">

                                                <i class="fa-solid fa-lock"></i>

                                                ရွေးချယ်ပြီးသော ယူနစ်

                                            </div>


                                            <input type="hidden" name="unit" value="{{ $harvest->unit }}">

                                        </div>
                                    @endif


                                    {{-- =================================================
                                 NOTE
                            ================================================== --}}

                                    <div class="harvest-field">

                                        <label class="harvest-label">

                                            <i class="fa-solid fa-note-sticky"></i>

                                            မှတ်ချက်

                                        </label>

                                        <textarea name="note" rows="5" placeholder="ရိတ်သိမ်းမှုနှင့် ပတ်သက်သော မှတ်ချက်ထည့်ရန်"
                                            class="harvest-textarea @error('note') is-invalid @enderror">{{ old('note') }}</textarea>

                                        <span class="note-hint">

                                            <i class="fa-solid fa-circle-info"></i>

                                            ရိတ်သိမ်းမှုအခြေအနေ၊ အရည်အသွေး
                                            သို့မဟုတ် အခြားလိုအပ်သောအချက်များကို
                                            ထည့်သွင်းနိုင်ပါသည်။

                                        </span>

                                        @error('note')
                                            <div class="invalid-feedback">

                                                {{ $message }}

                                            </div>
                                        @enderror

                                    </div>


                                    {{-- =================================================
                                 BUTTON
                            ================================================== --}}

                                    <div class="harvest-button-area">

                                        <button type="submit" class="harvest-submit-btn">

                                            <i class="fa-solid fa-wheat-awn me-2"></i>

                                            ရိတ်သိမ်းမှု ထည့်သွင်းမည်

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
