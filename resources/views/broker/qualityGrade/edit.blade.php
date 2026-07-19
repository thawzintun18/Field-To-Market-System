@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                သီးနှံအရည်အသွေးအဆင့် ပြင်ဆင်ခြင်း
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
                            အရည်အသွေးအဆင့် ပြင်ဆင်ခြင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <div class="row mt-3">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('quality_grade#update', $qualityGrade->id) }}" method="post">
                        @csrf

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                သီးနှံအမျိုးအစား
                            </label>
                            <div class="form-floating">
                                <input class="form-control" value="{{ $qualityGrade->name }}"
                                    id="floatingInput1" placeholder="Event name" type="text" disabled />
                                <label for="floatingInput1">
                                    သီးနှံအမျိုးအစား
                                </label>
                            </div>
                        </div>

                        <input type="hidden" name="crop_id" value="{{ $qualityGrade->crop_id }}">

                        <input type="hidden" name="grade_name" value="{{ $qualityGrade->grade_name }}">

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                အရည်အသွေးအဆင့်
                            </label>
                            <div class="form-floating">
                                <input class="form-control" value="{{ $qualityGrade->grade_name }}"
                                    id="floatingInput1" placeholder="Event name" type="text" disabled />
                                <label for="floatingInput1">
                                    အရည်အသွေးအဆင့်
                                </label>
                            </div>
                        </div>

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                အများဆုံး အစိုဓာတ် (%)
                            </label>
                            <div class="form-floating">
                                <input
                                    class="form-control @error('max_moisture')
                                    is-invalid
                                @enderror"
                                    name="max_moisture" value="{{ old('max_moisture', $qualityGrade->max_moisture) }}"
                                    id="floatingInput1" placeholder="Event name" type="text" />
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
                                <input
                                    class="form-control @error('max_impurity')
                                    is-invalid
                                @enderror"
                                    name="max_impurity" value="{{ old('max_impurity', $qualityGrade->max_impurity) }}"
                                    id="floatingInput1" placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    အများဆုံး အညစ်အကြေးပါ၀င်မှုထည့်ရန်
                                </label>
                                @error('max_impurity')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button class="btn btn-primary fw-normal text-white" type="submit">
                                အရည်အသွေးအဆင့် ပြင်ဆင်မည်
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
