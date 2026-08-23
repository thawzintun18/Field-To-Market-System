@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ရိတ်သိမ်းမှု အချက်အလက်များ ပြင်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer-crop#list') }}">သီးနှံစိုက်ပျိုးမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('harvest#list', $harvest->farmer_crop_id) }}">ရိတ်သိမ်းမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('harvest#edit', $harvest->id) }}">အချက်အလက်ပြင်ဆင်ရန်</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('harvest#list', $harvest->farmer_crop_id) }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-6 offset-md-3">
                <div class="card ">
                    <div class="card-body">
                        <form action="{{ route('harvest#update', $harvest->id) }}" method="POST">
                            @csrf

                            <input type="hidden" name="farmer_crop_id"
                                value="{{ old('farmer_crop_id', $harvest->farmer_crop_id) }}">

                            <div class=" my-3">
                                <label for="" class=" mb-2">ရိတ်သိမ်းသည့်ရက်စွဲ</label>
                                <input type="date" name="harvest_date"
                                    value="{{ old('harvest_date', $harvest->harvest_date) }}"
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
                                <input type="text" name="qty" value="{{ old('qty', $harvest->quantity) }}"
                                    placeholder="အရေအတွက်ထည့်ရန်"
                                    class="form-control @error('qty')
                                    is-invalid
                                @enderror">
                                @error('qty')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">ယူနစ်</label>
                                <select name="unit"
                                    class=" form-select @error('unit')
                                        is-invalid
                                    @enderror"
                                    id="">
                                    <option value="">ယူနစ် မပြောင်းပါ</option>
                                    <option value="basket" {{ old('unit') == 'basket' ? 'selected' : '' }}>
                                        တင်း</option>
                                    <option value="viss" {{ old('unit') == 'viss' ? 'selected' : '' }}>
                                        ပိဿာ</option>
                                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>
                                        ကီလိုဂရမ်</option>
                                    <option value="ton" {{ old('unit') == 'ton' ? 'selected' : '' }}>
                                        တန်</option>
                                </select>
                                @error('unit')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>

                            <div class=" my-3">
                                <label for="" class=" mb-2">မှတ်ချက်</label>
                                <textarea name="note"
                                    class=" form-control w-100 @error('note')
                                    is-invalid
                                @enderror"
                                    rows="5" placeholder="မှတ်ချက်ထည့်ရန်">{{ old('note', $harvest->notes) }}</textarea>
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

            <div class="row justify-content-center">

                <div class="col-xl-7 col-lg-8 col-md-10">

                    <div class="harvest-edit-card">

                        {{-- Decoration --}}
                        <div class="harvest-top-decoration"></div>


                        {{-- =====================================================
                    HEADER
                ====================================================== --}}

                        <div class="harvest-header">

                            <div class="d-flex align-items-center gap-3">

                                <div class="harvest-icon-box">
                                    <i class="fa-solid fa-wheat-awn"></i>
                                </div>

                                <div>
                                    <h4 class="harvest-title">
                                        ရိတ်သိမ်းစာရင်း ပြင်ဆင်ခြင်း
                                    </h4>

                                    <p class="harvest-subtitle text-white">
                                        ရိတ်သိမ်းထားသော သီးနှံအချက်အလက်များကို ပြင်ဆင်နိုင်ပါသည်
                                    </p>
                                </div>

                            </div>

                        </div>


                        {{-- =====================================================
                    FORM
                ====================================================== --}}

                        <div class="harvest-form-body">

                            <form action="{{ route('harvest#update', $harvest->id) }}" method="POST">

                                @csrf


                                {{-- Hidden Farmer Crop ID --}}
                                <input type="hidden" name="farmer_crop_id"
                                    value="{{ old('farmer_crop_id', $harvest->farmer_crop_id) }}">


                                {{-- =================================================
                            HARVEST DATE
                        ================================================== --}}

                                <div class="harvest-field">

                                    <label class="harvest-label">

                                        <i class="fa-regular fa-calendar-days"></i>

                                        ရိတ်သိမ်းသည့်ရက်စွဲ

                                    </label>


                                    <div class="harvest-input-wrapper">

                                        <i class="fa-regular fa-calendar-days harvest-input-icon"></i>

                                        <input type="date" name="harvest_date"
                                            value="{{ old('harvest_date', $harvest->harvest_date) }}"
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

                                        <i class="fa-solid fa-scale-balanced"></i>

                                        ရိတ်သိမ်းရရှိသည့် အရေအတွက်

                                    </label>


                                    <div class="harvest-input-wrapper">

                                        <i class="fa-solid fa-hashtag harvest-input-icon"></i>

                                        <input type="text" name="qty" value="{{ old('qty', $harvest->quantity) }}"
                                            placeholder="ရိတ်သိမ်းရရှိသည့် အရေအတွက်ထည့်ရန်"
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

                                <div class="harvest-field">

                                    <label class="harvest-label">

                                        <i class="fa-solid fa-weight-scale"></i>

                                        ယူနစ်

                                    </label>


                                    <div class="harvest-input-wrapper">

                                        <i class="fa-solid fa-boxes-stacked harvest-input-icon"></i>

                                        <select name="unit" class="harvest-select @error('unit') is-invalid @enderror">

                                            <option value="">
                                                ယူနစ် မပြောင်းပါ
                                            </option>

                                            <option value="basket"
                                                {{ old('unit', $harvest->unit) == 'basket' ? 'selected' : '' }}>
                                                တင်း
                                            </option>

                                            <option value="viss"
                                                {{ old('unit', $harvest->unit) == 'viss' ? 'selected' : '' }}>
                                                ပိဿာ
                                            </option>

                                            <option value="kg"
                                                {{ old('unit', $harvest->unit) == 'kg' ? 'selected' : '' }}>
                                                ကီလိုဂရမ်
                                            </option>

                                            <option value="ton"
                                                {{ old('unit', $harvest->unit) == 'ton' ? 'selected' : '' }}>
                                                တန်
                                            </option>

                                        </select>

                                    </div>


                                    @error('unit')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror


                                    <div class="unit-hint">

                                        <i class="fa-solid fa-circle-info"></i>

                                        ယူနစ်ကို မပြောင်းလိုပါက
                                        <strong>“ယူနစ် မပြောင်းပါ”</strong>
                                        ကိုထားခဲ့ပါ။

                                    </div>

                                </div>


                                {{-- =================================================
                            NOTE
                        ================================================== --}}

                                <div class="harvest-field">

                                    <label class="harvest-label">

                                        <i class="fa-regular fa-note-sticky"></i>

                                        မှတ်ချက်

                                    </label>


                                    <div class="harvest-input-wrapper">

                                        <i class="fa-regular fa-note-sticky harvest-input-icon textarea-icon"></i>

                                        <textarea name="note" rows="5" placeholder="ရိတ်သိမ်းမှုနှင့်ပတ်သက်သော မှတ်ချက်ထည့်ရန်"
                                            class="harvest-textarea @error('note') is-invalid @enderror">{{ old('note', $harvest->notes) }}</textarea>

                                    </div>


                                    @error('note')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- =================================================
                            SUBMIT
                        ================================================== --}}

                                <div class="harvest-submit-wrapper d-flex justify-content-center">

                                    <button type="submit" class="harvest-submit">

                                        <i class="fa-solid fa-pen-to-square"></i>

                                        ရိတ်သိမ်းစာရင်း ပြင်ဆင်မည်

                                    </button>

                                </div>


                                {{-- Bottom Note --}}

                                <div class="harvest-note">

                                    <i class="fa-solid fa-shield-halved"></i>

                                    ပြင်ဆင်ပြီးသော အချက်အလက်များကို သိမ်းဆည်းပြီးနောက်
                                    သီးနှံစာရင်းတွင် ပြန်လည်အသုံးပြုနိုင်ပါသည်။

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
