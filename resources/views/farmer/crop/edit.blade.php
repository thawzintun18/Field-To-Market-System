@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <h3 class=" fw-bold ">သီးနှံများ ထပ်ထည့်နိုင်ပါသည်</h3>
            <div class=" d-flex justify-content-end mt-1">
                <a href="{{ route('farmer#list') }}" class=" btn btn-success rounded-5 px-5">နောက်သို့</a>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-8 offset-md-2">
                <div class="card ">
                    <div class="card-body">

                        <form action="{{ route('farmer#editionCrop') }}" method="POST">
                            @csrf
                            <input type="hidden" name="id" value="{{ $crop->id }}">

                            <div class="row">
                                <div class="col my-3">
                                    <label class="mb-2">သီးနှံအမည်</label>

                                    <input type="text" name="cropName" value="{{ old('cropName', $crop->name) }}"
                                        placeholder="သီးနှံအမည်ထည့်ပါ"
                                        class="form-control @error('cropName') is-invalid @enderror">

                                    @error('cropName')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-center my-3">

                                <button type="submit" class="btn btn-info rounded-5 px-5">
                                    ပြင်ဆင်မည်
                                </button>

                            </div>
                        </form>

                        <div class=" d-flex justify-content-center">

                            <form action="{{ route('farmer#deleteCrop', $crop->id) }}" method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-danger rounded-5 px-5"
                                    onclick="return confirm('ဒီသီးနှံကို ဖျက်မှာသေချာပါသလား?')">
                                    ဖျက်မည်
                                </button>
                            </form>

                        </div>

                    </div>
                </div>
            </div>
        </div> --}}

        <div class="crop-edit-section">

            {{-- =========================================================
         DECORATIONS
    ========================================================== --}}

            <div class="edit-decoration one"></div>

            <div class="edit-decoration two"></div>


            <div class="row">

                <div class="col-md-8 col-lg-7 mx-auto">

                    <div class="crop-edit-card">


                        {{-- =================================================
                     HEADER
                ================================================== --}}

                        <div class="edit-card-header">

                            <div class="edit-header-content">

                                <div class="edit-header-icon">

                                    <i class="fa-solid fa-pen-to-square"></i>

                                </div>

                                <div>

                                    <h5 class="edit-header-title">
                                        သီးနှံအချက်အလက် ပြင်ဆင်ရန်
                                    </h5>

                                    <p class="edit-header-description">
                                        သီးနှံအမည်ကို ပြင်ဆင်ခြင်း သို့မဟုတ်
                                        ဖျက်ပစ်ခြင်း ပြုလုပ်နိုင်ပါသည်။
                                    </p>

                                </div>

                            </div>

                        </div>


                        {{-- =================================================
                     BODY
                ================================================== --}}

                        <div class="edit-card-body">

                            {{-- ===============================
                         EDIT FORM
                    ================================ --}}

                            <form action="{{ route('farmer#editionCrop') }}" method="POST">

                                @csrf

                                <input type="hidden" name="id" value="{{ $crop->id }}">


                                <div class="edit-form-group">

                                    {{-- LABEL --}}

                                    <label class="edit-input-label">

                                        <i class="fa-solid fa-wheat-awn"></i>

                                        သီးနှံအမည်

                                        <span class="required-mark">
                                            *
                                        </span>

                                    </label>


                                    {{-- INPUT --}}

                                    <div class="edit-input-wrapper">

                                        <i class="fa-solid fa-seedling edit-input-icon"></i>

                                        <input type="text" name="cropName" value="{{ old('cropName', $crop->name) }}"
                                            placeholder="သီးနှံအမည် ထည့်သွင်းပါ" autocomplete="off"
                                            class="form-control edit-crop-input
                                    @error('cropName')
                                        is-invalid
                                    @enderror">

                                    </div>


                                    {{-- ERROR --}}

                                    @error('cropName')
                                        <div class="edit-error">

                                            <i class="fa-solid fa-circle-exclamation"></i>

                                            {{ $message }}

                                        </div>
                                    @enderror

                                </div>


                                {{-- =================================================
                                ACTION BUTTONS
                                ================================================== --}}

                                <div class="crop-action-area my-3">

                                    {{-- UPDATE --}}

                                    <button type="submit" class="crop-update-btn">

                                        <i class="fa-solid fa-rotate"></i>

                                        ပြင်ဆင်မည်

                                    </button>

                                </div>

                            </form>

                            {{-- ===============================
                            DELETE FORM
                            ================================ --}}

                            <form action="{{ route('farmer#deleteCrop', $crop->id) }}" method="POST"
                                class="d-flex justify-content-center">

                                @csrf

                                @method('DELETE')

                                <button type="submit" class="crop-delete-btn"
                                    onclick="return confirm('ဒီသီးနှံကို ဖျက်မှာ သေချာပါသလား?')">

                                    <i class="fa-solid fa-trash-can"></i>

                                    ဖျက်မည်

                                </button>

                            </form>


                            {{-- =================================================
                         INFO
                    ================================================== --}}

                            <div class="edit-info-text">

                                <i class="fa-solid fa-circle-info"></i>

                                ပြင်ဆင်ပြီးပါက
                                <strong>ပြင်ဆင်မည်</strong>
                                ကိုနှိပ်ပါ။

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
