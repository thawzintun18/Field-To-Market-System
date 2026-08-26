@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                သီးနှံအရည်အသွေးအဆင့် အသစ်ထည့်သွင်းခြင်း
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
                        <a href="{{ route('quality_grade#list') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                သီးနှံအရည်အသွေးအဆင့် သတ်မှတ်ချက်များ
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            အရည်အသွေးအဆင့် အသစ်ထည့်သွင်းခြင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <div class="row mt-3">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('quality_grade#create') }}" method="post">
                        @csrf

                        <div class="mb-20">
                            <div class="form-floating">
                                <select name="crop_id" id="crop_id"
                                    class="form-select form-control @error('crop_id')
                                    is-invalid
                                @enderror"
                                    id="floatingSelect7" aria-label="Floating label select example">
                                    <option value="">သီးနှံအမျိုးအစားရွေးချယ်ပါ</option>
                                    @foreach ($crop as $item)
                                        <option value="{{ $item->id }}"
                                            {{ old('crop_id') == $item->id ? 'selected' : '' }}> {{ $item->name }}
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
                                    <option value="B" {{ old('grade_name') == 'B' ? 'selected' : '' }}>Grade B</option>
                                    <option value="C" {{ old('grade_name') == 'C' ? 'selected' : '' }}>Grade C</option>
                                </select>
                                <label for="floatingSelect7">အရည်အသွေးအဆင့်</label>
                                @error('grade_name')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div id="gradeMessage" class="alert alert-warning d-none"></div>

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                အများဆုံး အစိုဓာတ် (%)
                            </label>
                            <div class="form-floating">
                                <input id="max_moisture"
                                    class="form-control @error('max_moisture')
                                    is-invalid
                                @enderror"
                                    name="max_moisture" value="{{ old('max_moisture') }}" id="floatingInput1"
                                    placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    အများဆုံး အစိုဓာတ်ထည့်ရန်
                                </label>
                                @error('max_moisture')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                အများဆုံး အညစ်အကြေးပါ၀င်မှု (%)
                            </label>
                            <div class="form-floating">
                                <input id="max_impurity"
                                    class="form-control @error('max_impurity')
                                    is-invalid
                                @enderror"
                                    name="max_impurity" value="{{ old('max_impurity') }}" id="floatingInput1"
                                    placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    အများဆုံး အညစ်အကြေးပါ၀င်မှုထည့်ရန်
                                </label>
                                @error('max_impurity')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button id="submitBtn" class="btn btn-primary fw-normal text-white" type="submit">
                                အရည်အသွေးအဆင့် ထည့်သွင်းမည်
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div> --}}




        <div class="card quality-card p-20 mb-4">

            <div class="quality-card-content">

                <!-- Header -->
                <div class="quality-header">

                    <div class="quality-icon">
                        <i class="fa-solid fa-ranking-star"></i>
                    </div>

                    <h4>အရည်အသွေးအဆင့် သတ်မှတ်ခြင်း</h4>

                    <p>
                        သီးနှံအလိုက် အရည်အသွေးစံနှုန်းများကို သတ်မှတ်ပေးပါ
                    </p>

                </div>


                <div class="row mt-3">

                    <div class="col-md-6 offset-md-3">

                        <form action="{{ route('quality_grade#create') }}" method="post">

                            @csrf


                            <!-- Crop -->
                            <div class="quality-form-group">

                                <div class="quality-label">
                                    <i class="fa-solid fa-seedling"></i>
                                    <span>သီးနှံအမျိုးအစား</span>
                                </div>

                                <div class="form-floating quality-floating">

                                    <select name="crop_id" id="crop_id"
                                        class="form-select form-control @error('crop_id') is-invalid @enderror"
                                        id="floatingSelect7" aria-label="Floating label select example">

                                        <option value="">
                                            သီးနှံအမျိုးအစားရွေးချယ်ပါ
                                        </option>

                                        @foreach ($crop as $item)
                                            <option value="{{ $item->id }}"
                                                {{ old('crop_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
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


                            <!-- Grade -->
                            <div class="quality-form-group">

                                <div class="quality-label">
                                    <i class="fa-solid fa-medal"></i>
                                    <span>အရည်အသွေးအဆင့်</span>
                                </div>

                                <div class="form-floating quality-floating">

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


                            <!-- Grade Message -->
                            <div id="gradeMessage" class="alert alert-warning d-none">
                            </div>


                            <!-- Max Moisture -->
                            <div class="quality-form-group">

                                <div class="quality-label">
                                    <i class="fa-solid fa-droplet"></i>
                                    <span>အများဆုံး အစိုဓာတ် (%)</span>
                                </div>

                                <div class="form-floating quality-floating">

                                    <input id="max_moisture"
                                        class="form-control @error('max_moisture') is-invalid @enderror" name="max_moisture"
                                        value="{{ old('max_moisture') }}" id="floatingInput1" placeholder="Event name"
                                        type="text" />

                                    <label for="floatingInput1">
                                        အများဆုံး အစိုဓာတ်ထည့်ရန်
                                    </label>

                                    @error('max_moisture')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <!-- Max Impurity -->
                            <div class="quality-form-group">

                                <div class="quality-label">
                                    <i class="fa-solid fa-filter"></i>
                                    <span>အများဆုံး အညစ်အကြေးပါ၀င်မှု (%)</span>
                                </div>

                                <div class="form-floating quality-floating">

                                    <input id="max_impurity"
                                        class="form-control @error('max_impurity') is-invalid @enderror" name="max_impurity"
                                        value="{{ old('max_impurity') }}" id="floatingInput1" placeholder="Event name"
                                        type="text" />

                                    <label for="floatingInput1">
                                        အများဆုံး အညစ်အကြေးပါ၀င်မှုထည့်ရန်
                                    </label>

                                    @error('max_impurity')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>


                            <!-- Submit -->
                            <div class="quality-submit-wrapper">

                                <button id="submitBtn" class="btn quality-submit-btn fw-normal text-white" type="submit">

                                    <i class="fa-solid fa-circle-check"></i>

                                    အရည်အသွေးအဆင့် ထည့်သွင်းမည်

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@section('CheckGrade')
    <script>
        $('#crop_id').change(function() {

            let cropId = $(this).val();

            if (cropId == '') {

                $('#gradeSection').show();
                $('#gradeMessage').addClass('d-none');

                $('#max_moisture').prop('disabled', false);
                $('#max_impurity').prop('disabled', false);
                $('#submitBtn').prop('disabled', false);

                return;
            }

            GradeCheck = {
                'crop_id': cropId
            }

            $.ajax({
                type: 'GET',
                url: "{{ route('quality_grade#checkGrade') }}",
                data: GradeCheck,
                dataType: "json",
                success: function(res) {

                    if (res.grade) {

                        $('#gradeSection').show();
                        $('#grade_name').val(res.grade);

                        $('#gradeMessage').addClass('d-none');

                        $('#max_moisture').prop('disabled', false);
                        $('#max_impurity').prop('disabled', false);
                        $('#submitBtn').prop('disabled', false);

                    } else {

                        $('#gradeSection').hide();

                        $('#gradeMessage')
                            .removeClass('d-none')
                            .text(res.message);

                        $('#max_moisture').prop('disabled', true);
                        $('#max_impurity').prop('disabled', true);
                        $('#submitBtn').prop('disabled', true);
                    }

                }

            });

        });
    </script>
@endsection
