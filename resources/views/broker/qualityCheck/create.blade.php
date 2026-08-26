@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ၀ယ်ယူထားသောသီးနှံအရည်အသွေးစစ်ဆေးမှု အသစ်ထည့်သွင်းခြင်း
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
                        <a href="{{ route('purchase#list') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                သီးနှံဝယ်ယူမှုမှတ်တမ်းများ
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            သီးနှံအရည်အသွေးစစ်ဆေးမှု အသစ်ထည့်သွင်းခြင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <h3> {{ $purchase->name }} သီးနှံအတွက် အရည်အသွေးစစ်ဆေးမှုထည့်မည်</h3>
            <div class="row mt-3">
                <div class="row">
                    <div class="col-md-7">
                        <div class="card bg-white rounded-10 border border-white mb-4">
                            <div class="default-table-area mx-minus-1 table-team-members">
                                <div class="table-responsive">
                                    <table class="table align-middle w-100">
                                        <thead>
                                            <tr>
                                                <th class="fw-medium" scope="col">
                                                    အရည်အသွေးအဆင့်
                                                </th>
                                                <th class="fw-medium" scope="col">
                                                    အများဆုံး အစိုဓာတ် (%)
                                                </th>
                                                <th class="fw-medium text-start" scope="col">
                                                    အများဆုံး အညစ်အကြေးပါ၀င်မှု (%)
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            @foreach ($quality_grade as $item)
                                                <tr>
                                                    <td class="border-0">
                                                        Grade {{ $item->grade_name }}
                                                    </td>
                                                    <td class="text-body border-0">
                                                        {{ $item->max_moisture }}%
                                                    </td>
                                                    <td class="border-0">
                                                        {{ $item->max_impurity }}%
                                                    </td>
                                                </tr>
                                            @endforeach

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5">
                        <form action="{{ route('quality_check#create') }}" method="post">
                            @csrf

                            <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    အစိုဓာတ် (%)
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('moisture_percentage')
                                    is-invalid
                                @enderror"
                                        name="moisture_percentage" value="{{ old('moisture_percentage') }}"
                                        id="floatingInput1" placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        အစိုဓာတ်ထည့်ရန်
                                    </label>
                                    @error('moisture_percentage')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    အညစ်အကြေးပါ၀င်မှု (%)
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('impurity_percentage')
                                    is-invalid
                                @enderror"
                                        name="impurity_percentage" value="{{ old('impurity_percentage') }}"
                                        id="floatingInput1" placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        အညစ်အကြေးပါ၀င်မှုထည့်ရန်
                                    </label>
                                    @error('impurity_percentage')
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

            </div>
        </div> --}}




        <div class="card quality-check-card p-20 mb-4">

            <div class="quality-check-content">

                <!-- =====================================
                     PAGE TITLE
                ====================================== -->
                <div class="quality-check-title">

                    <div class="quality-title-icon">
                        <i class="fa-solid fa-microscope"></i>
                    </div>

                    <div>
                        <h3>
                            {{ $purchase->name }} သီးနှံအတွက် အရည်အသွေးစစ်ဆေးမှုထည့်မည်
                        </h3>

                        <p>
                            သီးနှံ၏ အစိုဓာတ်နှင့် အညစ်အကြေးပါဝင်မှုကို စစ်ဆေးထည့်သွင်းပါ
                        </p>
                    </div>

                </div>


                <div class="row mt-3">

                    <!-- =====================================
                         QUALITY STANDARD TABLE
                    ====================================== -->
                    <div class="col-md-7">

                        <div class="card quality-standard-card">

                            <div class="quality-table-header">

                                <div class="quality-table-icon">
                                    <i class="fa-solid fa-chart-column"></i>
                                </div>

                                <div>
                                    <h5>အရည်အသွေးစံနှုန်း</h5>

                                    <span>
                                        သတ်မှတ်ထားသော Quality Grade များ
                                    </span>
                                </div>

                            </div>


                            <div class="quality-table-wrapper">

                                <div class="table-responsive">

                                    <table class="table align-middle w-100 quality-table">

                                        <thead>
                                            <tr>

                                                <th class="fw-medium" scope="col">
                                                    <i class="fa-solid fa-medal me-1"></i>
                                                    အရည်အသွေးအဆင့်
                                                </th>

                                                <th class="fw-medium" scope="col">
                                                    <i class="fa-solid fa-droplet me-1"></i>
                                                    အများဆုံး အစိုဓာတ် (%)
                                                </th>

                                                <th class="fw-medium text-start" scope="col">
                                                    <i class="fa-solid fa-filter me-1"></i>
                                                    အများဆုံး အညစ်အကြေးပါ၀င်မှု (%)
                                                </th>

                                            </tr>
                                        </thead>


                                        <tbody>

                                            @foreach ($quality_grade as $item)
                                                <tr>

                                                    <td class="border-0">

                                                        <span class="grade-badge">

                                                            <i class="fa-solid fa-star"></i>

                                                            Grade {{ $item->grade_name }}

                                                        </span>

                                                    </td>

                                                    <td class="text-body border-0">

                                                        <span class="percentage-value moisture">

                                                            <i class="fa-solid fa-droplet"></i>

                                                            {{ $item->max_moisture }}%

                                                        </span>

                                                    </td>

                                                    <td class="border-0">

                                                        <span class="percentage-value impurity">

                                                            <i class="fa-solid fa-filter"></i>

                                                            {{ $item->max_impurity }}%

                                                        </span>

                                                    </td>

                                                </tr>
                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>


                    <!-- =====================================
                         QUALITY CHECK FORM
                    ====================================== -->
                    <div class="col-md-5">

                        <div class="card quality-form-card">

                            <div class="quality-form-header">

                                <div class="quality-form-icon">
                                    <i class="fa-solid fa-vial"></i>
                                </div>

                                <div>
                                    <h5>အရည်အသွေးစစ်ဆေးမှု</h5>

                                    <span>
                                        စစ်ဆေးရရှိသော တန်ဖိုးများထည့်ပါ
                                    </span>
                                </div>

                            </div>


                            <form action="{{ route('quality_check#create') }}" method="post">

                                @csrf

                                <input type="hidden" name="purchase_id" value="{{ $purchase->id }}">


                                <!-- Moisture -->
                                <div class="quality-input-group">

                                    <div class="quality-input-label">

                                        <i class="fa-solid fa-droplet"></i>

                                        <span>
                                            အစိုဓာတ် (%)
                                        </span>

                                    </div>

                                    <div class="form-floating">

                                        <input
                                            class="form-control quality-input @error('moisture_percentage') is-invalid @enderror"
                                            name="moisture_percentage" value="{{ old('moisture_percentage') }}"
                                            id="floatingInput1" placeholder="Event name" type="text" />

                                        <label for="floatingInput1">
                                            အစိုဓာတ်ထည့်ရန်
                                        </label>

                                        @error('moisture_percentage')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                </div>


                                <!-- Impurity -->
                                <div class="quality-input-group">

                                    <div class="quality-input-label">

                                        <i class="fa-solid fa-filter"></i>

                                        <span>
                                            အညစ်အကြေးပါ၀င်မှု (%)
                                        </span>

                                    </div>

                                    <div class="form-floating">

                                        <input
                                            class="form-control quality-input @error('impurity_percentage') is-invalid @enderror"
                                            name="impurity_percentage" value="{{ old('impurity_percentage') }}"
                                            id="floatingInput1" placeholder="Event name" type="text" />

                                        <label for="floatingInput1">
                                            အညစ်အကြေးပါ၀င်မှုထည့်ရန်
                                        </label>

                                        @error('impurity_percentage')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror

                                    </div>

                                </div>


                                <!-- Submit -->
                                <div class="quality-button-area">

                                    <div class="d-flex justify-content-center">

                                        <button id="submitBtn" class="btn quality-submit-btn fw-normal text-white"
                                            type="submit">

                                            <i class="fa-solid fa-circle-check"></i>

                                            အရည်အသွေးအဆင့် ထည့်သွင်းမည်

                                        </button>

                                    </div>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
