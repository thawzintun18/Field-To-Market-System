@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <h3 class=" fw-bold ">{{ $farmerCrop->name }}စိုက်ခင်း အတွက်ကုန်ကျစရိတ်ထည့်နိုင်ပါသည်</h3>
            <div class=" d-flex justify-content-end mt-1">
                <a href="{{ route('farmer-crop#list') }}" class=" btn btn-success rounded-5 px-5">နောက်သို့</a>
            </div>
        </div>

        {{-- <div class="row my-3">
            <div class="col-md-8 offset-md-2">
                <div class="card ">
                    <div class="card-body">

                        <form action="{{ route('farmer#createCropExpense') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <input type="hidden" name="farmer_crop_id" value="{{ $farmerCrop->id }}">

                            <div class="row ">
                                <div class="col my-3">
                                    <label for="" class=" mb-2">စိုက်ခင်းအမည်</label>
                                    <input type="text" name="cropName" value="{{ $farmerCrop->name }}" readonly
                                        class="form-control">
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
        </div> --}}

        <div class="expense-page">

            {{-- Background Shapes --}}
            <div class="expense-bg-shape one"></div>
            <div class="expense-bg-shape two"></div>
            <div class="expense-bg-shape three"></div>


            <div class="container">

                <div class="row justify-content-center">

                    <div class="col-xl-8 col-lg-9 col-md-10">

                        <div class="expense-card">

                            {{-- =====================================================
                        HEADER
                    ====================================================== --}}

                            <div class="expense-header">

                                <div class="expense-header-content">

                                    <div class="expense-icon">
                                        <i class="fa-solid fa-money-bill-transfer"></i>
                                    </div>

                                    <h4 class="expense-title text-white">
                                        စိုက်ပျိုးရေး ကုန်ကျစရိတ်
                                    </h4>

                                    <p class="expense-subtitle">
                                        သီးနှံစိုက်ခင်းအတွက် ကုန်ကျစရိတ်အချက်အလက်များ ထည့်သွင်းပါ
                                    </p>

                                </div>

                            </div>


                            {{-- =====================================================
                        FORM
                    ====================================================== --}}

                            <div class="expense-body">

                                <form action="{{ route('farmer#createCropExpense') }}" method="POST"
                                    enctype="multipart/form-data">

                                    @csrf


                                    <input type="hidden" name="farmer_crop_id" value="{{ $farmerCrop->id }}">


                                    {{-- =================================================
                                CROP NAME
                            ================================================== --}}

                                    <div class="expense-field">

                                        <label class="expense-label">

                                            <i class="fa-solid fa-seedling"></i>

                                            စိုက်ခင်းအမည်

                                        </label>

                                        <div class="expense-input-wrapper">

                                            <i class="fa-solid fa-leaf expense-input-icon"></i>

                                            <input type="text" name="cropName" value="{{ $farmerCrop->name }}" readonly
                                                class="expense-input">

                                        </div>

                                    </div>


                                    {{-- =================================================
                                DATE
                            ================================================== --}}

                                    <div class="expense-field">

                                        <label class="expense-label">

                                            <i class="fa-solid fa-calendar-days"></i>

                                            ကုန်ကျသည့်နေ့

                                            <span class="required-star">*</span>

                                        </label>

                                        <div class="expense-input-wrapper">

                                            <i class="fa-solid fa-calendar expense-input-icon"></i>

                                            <input type="date" name="date" value="{{ old('date') }}"
                                                class="expense-input
                                        @error('date') is-invalid @enderror">

                                        </div>

                                        @error('date')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- =================================================
                                EXPENSE TYPE
                            ================================================== --}}

                                    <div class="expense-field">

                                        <label class="expense-label">

                                            <i class="fa-solid fa-tags"></i>

                                            ကုန်ကျစရိတ်အမျိုးအစား

                                            <span class="required-star">*</span>

                                        </label>

                                        <div class="expense-input-wrapper">

                                            <i class="fa-solid fa-receipt expense-input-icon"></i>

                                            <input type="text" name="expenseType" value="{{ old('expenseType') }}"
                                                placeholder="ဥပမာ - မြေဩဇာ၊ မျိုးစေ့၊ ဆေး၊ အလုပ်သမားခ..."
                                                class="expense-input
                                        @error('expenseType') is-invalid @enderror">

                                        </div>

                                        @error('expenseType')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- =================================================
                                DESCRIPTION
                            ================================================== --}}

                                    <div class="expense-field">

                                        <label class="expense-label">

                                            <i class="fa-solid fa-align-left"></i>

                                            အသေးစိတ်

                                        </label>

                                        <textarea name="description" rows="5" placeholder="ကုန်ကျစရိတ်နှင့်ပတ်သက်သော အသေးစိတ်အချက်အလက်များ ထည့်ပါ..."
                                            class="expense-textarea
                                    @error('description') is-invalid @enderror">{{ old('description') }}</textarea>

                                        @error('description')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- =================================================
                                AMOUNT
                            ================================================== --}}

                                    <div class="expense-field">

                                        <label class="expense-label">

                                            <i class="fa-solid fa-money-bill-wave"></i>

                                            ကုန်ကျငွေ

                                            <span class="required-star">*</span>

                                        </label>

                                        <div class="expense-input-wrapper">

                                            <i class="fa-solid fa-coins expense-input-icon"></i>

                                            <input type="number" name="amount" value="{{ old('amount') }}" min="0"
                                                step="0.01" placeholder="ကုန်ကျငွေထည့်ရန်"
                                                class="expense-input
                                        @error('amount') is-invalid @enderror">

                                        </div>

                                        @error('amount')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>


                                    {{-- =================================================
                                RECEIPT IMAGE
                            ================================================== --}}

                                    <div class="expense-field">

                                        <label class="expense-label">

                                            <i class="fa-solid fa-image"></i>

                                            ပြေစာပုံ

                                        </label>

                                        <div class="receipt-upload">

                                            <input type="file" name="receiptImage"
                                                accept="image/jpeg,image/jpg,image/png,image/webp"
                                                class="expense-input
                                        @error('receiptImage') is-invalid @enderror"
                                                onchange="previewReceipt(event)">

                                        </div>

                                        @error('receiptImage')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror


                                        {{-- IMAGE PREVIEW --}}

                                        <div id="receiptPreviewBox" class="receipt-preview-box">

                                            <img src="" id="receiptPreview" alt="ပြေစာပုံ Preview">

                                            <div class="mt-2 text-muted small">
                                                <i class="fa-solid fa-eye me-1"></i>
                                                ပြေစာပုံကို ကြိုတင်ကြည့်ရှုခြင်း
                                            </div>

                                        </div>

                                    </div>


                                    {{-- =================================================
                                BUTTON
                            ================================================== --}}

                                    <div class="d-flex justify-content-center mt-4">

                                        <button type="submit" class="expense-submit">

                                            <i class="fa-solid fa-circle-plus me-2"></i>

                                            ထည့်သွင်းမည်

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

@section('JS-content')
    <script>
        function previewReceipt(event) {

            const file =
                event.target.files[0];

            const preview =
                document.getElementById(
                    'receiptPreview'
                );

            const previewBox =
                document.getElementById(
                    'receiptPreviewBox'
                );


            if (!file) {

                previewBox.classList.remove('show');

                preview.src = '';

                return;
            }


            // File type validation

            const allowedTypes = [
                'image/jpeg',
                'image/jpg',
                'image/png',
                'image/webp'
            ];


            if (!allowedTypes.includes(file.type)) {

                alert(
                    'JPG, JPEG, PNG နှင့် WEBP ပုံဖိုင်များသာ ရွေးချယ်နိုင်ပါသည်။'
                );

                event.target.value = '';

                previewBox.classList.remove('show');

                return;
            }


            // File size validation - 2MB

            if (file.size > 2 * 1024 * 1024) {

                alert(
                    'ပြေစာပုံဖိုင်သည် 2MB ထက် မကျော်ရပါ။'
                );

                event.target.value = '';

                previewBox.classList.remove('show');

                return;
            }


            const reader =
                new FileReader();


            reader.onload =
                function(e) {

                    preview.src =
                        e.target.result;

                    previewBox.classList.add(
                        'show'
                    );

                };


            reader.readAsDataURL(file);

        }
    </script>
@endsection
