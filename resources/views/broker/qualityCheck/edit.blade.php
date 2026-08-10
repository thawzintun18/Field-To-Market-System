@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ၀ယ်ယူထားသောသီးနှံအရည်အသွေးစစ်ဆေးမှု ပြင်ဆင်ခြင်း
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
                        <a href="{{ route('quality_check#list') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                ၀ယ်ယူထားသောသီးနှံအရည်အသွေးစစ်ဆေးပြီးစာရင်း
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            သီးနှံအရည်အသွေးစစ်ဆေးမှု ပြင်ဆင်ခြင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <h3> {{ $purchase->name }} သီးနှံအတွက် အရည်အသွေးစစ်ဆေးမှုပြင်ဆင်မည်</h3>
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
                        <form action="{{ route('quality_check#update' , $quality_check->id) }}" method="post">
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
                                        name="moisture_percentage" value="{{ old('moisture_percentage' , $quality_check->moisture_percentage) }}"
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
                                        name="impurity_percentage" value="{{ old('impurity_percentage' , $quality_check->impurity_percentage) }}"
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
        </div>
    </div>
@endsection
