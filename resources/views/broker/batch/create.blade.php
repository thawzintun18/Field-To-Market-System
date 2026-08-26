@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                Batch အသစ်ဖန်တီးခြင်း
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
                    <li aria-current="page" class="breadcrumb-item active">
                        <a href="{{ route('warehouse#directPage') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                ဂိုဒေါင်စာရင်း
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <a href="{{ route('warehouse#detail', $warehouse_id) }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                ဂိုဒေါင်အသေးစိတ်အချက်အလက်
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            Batch အသစ်ဖန်တီးခြင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <h3 class=" my-3" style="text-align: justify; line-height: 30px;">
            </h3>
            <div class="row mt-3">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('batch#create') }}" method="post">
                        @csrf

                        <input type="hidden" name="warehouse_id" value="{{ $warehouse_id }}">
                        <div class="mb-20">
                            <div class="form-floating">
                                <select name="crop_id" id="crop_id"
                                    class="form-select form-control @error('crop_id')
                                    is-invalid
                                @enderror"
                                    id="floatingSelect7" aria-label="Floating label select example">
                                    <option value="">သီးနှံအမျိုးအစားရွေးချယ်ပါ</option>
                                    @foreach ($crop_name as $item)
                                        <option value="{{ $item->crop_id }}"
                                            {{ old('crop_id') == $item->crop_id ? 'selected' : '' }}> {{ $item->crop_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <label for="floatingSelect7">သီးနှံအမျိုးအစား</label>
                                @error('crop_id')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20" id="gradeSection">
                            <div class="form-floating">
                                <select name="grade_name" id="grade_name"
                                    class="form-select form-control @error('grade_name')
                                    is-invalid
                                @enderror"
                                    id="floatingSelect7" aria-label="Floating label select example">
                                    <option value="">အရည်အသွေးအဆင့်ရွေးချယ်ပါ</option>
                                    <option value="A" {{ old('grade_name') == 'A' ? 'selected' : '' }}>Grade A</option>
                                    <option value="B" {{ old('grade_name') == 'B' ? 'selected' : '' }}>Grade B
                                    </option>
                                    <option value="C" {{ old('grade_name') == 'C' ? 'selected' : '' }}>Grade C
                                    </option>

                                </select>
                                <label for="floatingSelect7">အရည်အသွေးအဆင့်</label>
                                @error('grade_name')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20" id="gradeSection">
                            <div class="form-floating">
                                <select name="unit" id="unit"
                                    class="form-select form-control @error('unit')
                                    is-invalid
                                @enderror"
                                    id="floatingSelect7" aria-label="Floating label select example">
                                    <option value="">ယူနစ်ရွေးချယ်ပါ</option>
                                    <option value="basket" {{ old('unit') == 'basket' ? 'selected' : '' }}>တင်း</option>
                                    <option value="viss" {{ old('unit') == 'viss' ? 'selected' : '' }}>ပိဿာ</option>
                                    <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>ကီလိုဂရမ်</option>
                                    <option value="ton" {{ old('unit') == 'ton' ? 'selected' : '' }}>တန်</option>
                                </select>
                                <label for="floatingSelect7">ယူနစ်</label>
                                @error('unit')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20" id="basketKgSection" style="display:none">
                            <label class="label fs-16 mb-2">
                                တစ်တင်းရဲ့ ကီလိုဂရမ်
                            </label>
                            <div class="form-floating">
                                <input id="basket_kg"
                                    class="form-control @error('basket_kg')
                                    is-invalid
                                @enderror"
                                    name="basket_kg" value="{{ old('basket_kg') }}" id="floatingInput1"
                                    placeholder="Event name" type="text" required/>
                                <label for="floatingInput1">
                                    တစ်တင်းရဲ့ ကီလိုဂရမ်ထည့်ရန်
                                </label>
                                @error('basket_kg')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button class="btn btn-primary fw-normal text-white" type="submit">
                                Batch အသစ်ဖန်တီးမည်
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div> --}}




        <div class="batch-create-card mb-4">

            <div class="row mt-3">

                <div class="col-md-6 offset-md-3">

                    <div class="batch-form-wrapper">

                        {{-- ==========================================
                     HEADER
                =========================================== --}}

                        <div class="batch-form-header">

                            <div class="batch-header-icon">

                                <i class="fa-solid fa-layer-group"></i>

                            </div>

                            <h3>
                                Batch အသစ်ဖန်တီးရန်
                            </h3>

                            <p>
                                သီးနှံနှင့် အရည်အသွေးအချက်အလက်များကို ဖြည့်သွင်းပါ
                            </p>

                        </div>


                        <form action="{{ route('batch#create') }}" method="post">

                            @csrf

                            <input type="hidden" name="warehouse_id" value="{{ $warehouse_id }}">


                            {{-- ==========================================
                         CROP
                    =========================================== --}}

                            <div class="batch-form-group">

                                <div class="batch-field-title">

                                    <i class="fa-solid fa-seedling"></i>

                                    <span>
                                        သီးနှံအမျိုးအစား
                                    </span>

                                </div>

                                <div class="form-floating batch-floating">

                                    <select name="crop_id" id="crop_id"
                                        class="form-select form-control @error('crop_id') is-invalid @enderror"
                                        id="floatingSelect7" aria-label="Floating label select example">

                                        <option value="">
                                            သီးနှံအမျိုးအစားရွေးချယ်ပါ
                                        </option>

                                        @foreach ($crop_name as $item)
                                            <option value="{{ $item->crop_id }}"
                                                {{ old('crop_id') == $item->crop_id ? 'selected' : '' }}>

                                                {{ $item->crop_name }}

                                            </option>
                                        @endforeach

                                    </select>

                                    <label for="floatingSelect7">
                                        သီးနှံအမျိုးအစား
                                    </label>

                                    @error('crop_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- ==========================================
                         GRADE
                    =========================================== --}}

                            <div class="batch-form-group" id="gradeSection">

                                <div class="batch-field-title">

                                    <i class="fa-solid fa-ranking-star"></i>

                                    <span>
                                        အရည်အသွေးအဆင့်
                                    </span>

                                </div>

                                <div class="form-floating batch-floating">

                                    <select name="grade_name" id="grade_name"
                                        class="form-select form-control @error('grade_name') is-invalid @enderror"
                                        id="floatingSelect7" aria-label="Floating label select example">

                                        <option value="">
                                            အရည်အသွေးအဆင့်ရွေးချယ်ပါ
                                        </option>

                                        <option value="A" {{ old('grade_name') == 'A' ? 'selected' : '' }}>
                                            Grade A
                                        </option>

                                        <option value="B" {{ old('grade_name') == 'B' ? 'selected' : '' }}>
                                            Grade B
                                        </option>

                                        <option value="C" {{ old('grade_name') == 'C' ? 'selected' : '' }}>
                                            Grade C
                                        </option>

                                    </select>

                                    <label for="floatingSelect7">
                                        အရည်အသွေးအဆင့်
                                    </label>

                                    @error('grade_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- ==========================================
                         UNIT
                    =========================================== --}}

                            <div class="batch-form-group" id="gradeSection">

                                <div class="batch-field-title">

                                    <i class="fa-solid fa-scale-balanced"></i>

                                    <span>
                                        ယူနစ်
                                    </span>

                                </div>

                                <div class="form-floating batch-floating">

                                    <select name="unit" id="unit"
                                        class="form-select form-control @error('unit') is-invalid @enderror"
                                        id="floatingSelect7" aria-label="Floating label select example">

                                        <option value="">
                                            ယူနစ်ရွေးချယ်ပါ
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

                                    <label for="floatingSelect7">
                                        ယူနစ်
                                    </label>

                                    @error('unit')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- ==========================================
                         BASKET KG
                    =========================================== --}}

                            <div class="mb-20" id="basketKgSection" style="display:none">

                                <div class="batch-field-title">

                                    <i class="fa-solid fa-weight-scale"></i>

                                    <span>
                                        တစ်တင်း၏ အလေးချိန်
                                    </span>

                                </div>

                                <div class="form-floating">

                                    <input id="basket_kg" class="form-control @error('basket_kg') is-invalid @enderror"
                                        name="basket_kg" value="{{ old('basket_kg') }}" id="floatingInput1"
                                        placeholder="Event name" type="text" required />

                                    <label for="floatingInput1">

                                        တစ်တင်းရဲ့ ကီလိုဂရမ်ထည့်ရန်

                                    </label>

                                    @error('basket_kg')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            {{-- ==========================================
                         BUTTON
                    =========================================== --}}

                            <div class="batch-submit-wrapper">

                                <div class="d-flex justify-content-center">

                                    <button class="btn batch-submit-btn" type="submit">

                                        <i class="fa-solid fa-layer-group me-2"></i>

                                        Batch အသစ်ဖန်တီးမည်

                                    </button>

                                </div>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@section('BasketKgSection')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const unit = document.getElementById('unit');
            const basketKgSection = document.getElementById('basketKgSection');

            function toggleBasketKg() {
                if (unit.value === 'basket') {
                    basketKgSection.style.display = 'block';
                } else {
                    basketKgSection.style.display = 'none';
                }
            }

            // Page Load
            toggleBasketKg();

            // Change Event
            unit.addEventListener('change', toggleBasketKg);

        });
    </script>
@endsection
