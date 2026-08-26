@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ဂိုဒေါင်အသေးစိတ်အချက်အလက်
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
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            ဂိုဒေါင်အသေးစိတ်အချက်အလက်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        {{-- <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <h3 class="mb-0">
                ဂိုဒေါင်အချက်အလက်
            </h3>

            <div class="card-body mt-3">
                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            ဂိုဒေါင်အမည်
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $warehouse[0]->name }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            မြို့
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $warehouse[0]->city }}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold text-muted">
                            ဂိုဒေါင်တည်နေရာ
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $warehouse[0]->location }}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold text-muted">
                            ဂိုဒေါင်သိုလှောင်နိုင်စွမ်း
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            <i class="ri-scales-3-line text-primary me-2"></i>
                            {{ $warehouse[0]->capacity }} MT
                        </div>
                    </div>

                </div>
            </div>
        </div> --}}




        <div class="warehouse-detail-card mb-4">

            {{-- =========================================
         HEADER
    ========================================== --}}

            <div class="warehouse-detail-header">

                <div class="warehouse-detail-icon">

                    <i class="fa-solid fa-warehouse"></i>

                </div>

                <div>

                    <h3 class="warehouse-detail-title">
                        ဂိုဒေါင်အချက်အလက်
                    </h3>

                    <p class="warehouse-detail-subtitle">
                        ဂိုဒေါင်၏ အခြေခံအချက်အလက်များ
                    </p>

                </div>

            </div>


            <div class="card-body p-0 mt-4">

                <div class="row g-4">


                    {{-- =========================================
                 WAREHOUSE NAME
            ========================================== --}}

                    <div class="col-md-6">

                        <div class="warehouse-info-box warehouse-info-orange">

                            <div class="warehouse-info-icon warehouse-icon-orange">

                                <i class="fa-solid fa-signature"></i>

                            </div>

                            <span class="warehouse-info-label">
                                ဂိုဒေါင်အမည်
                            </span>

                            <div class="warehouse-info-value">
                                {{ $warehouse[0]->name }}
                            </div>

                        </div>

                    </div>


                    {{-- =========================================
                 CITY
            ========================================== --}}

                    <div class="col-md-6">

                        <div class="warehouse-info-box warehouse-info-blue">

                            <div class="warehouse-info-icon warehouse-icon-blue">

                                <i class="fa-solid fa-city"></i>

                            </div>

                            <span class="warehouse-info-label">
                                မြို့
                            </span>

                            <div class="warehouse-info-value">
                                {{ $warehouse[0]->city }}
                            </div>

                        </div>

                    </div>


                    {{-- =========================================
                 LOCATION
            ========================================== --}}

                    <div class="col-md-12">

                        <div class="warehouse-location-box">

                            <div class="warehouse-location-icon">

                                <i class="fa-solid fa-location-dot"></i>

                            </div>

                            <div>

                                <span class="warehouse-info-label mb-1">
                                    ဂိုဒေါင်တည်နေရာ
                                </span>

                                <div class="warehouse-info-value">
                                    {{ $warehouse[0]->location }}
                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- =========================================
                 CAPACITY
            ========================================== --}}

                    <div class="col-md-12">

                        <div class="warehouse-info-box warehouse-info-green">

                            <div class="warehouse-info-icon warehouse-icon-green">

                                <i class="fa-solid fa-boxes-stacked"></i>

                            </div>

                            <span class="warehouse-info-label">
                                ဂိုဒေါင်သိုလှောင်နိုင်စွမ်း
                            </span>

                            <div>

                                <span class="warehouse-capacity-value">

                                    <i class="fa-solid fa-weight-hanging"></i>

                                    {{ $warehouse[0]->capacity }} MT

                                </span>

                            </div>

                        </div>

                    </div>


                </div>

            </div>

        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                <h3>{{ $warehouse[0]->name }} တွင် သိမ်းထားသော Batch များ</h3>
                <div class=" d-md-flex justify-content-end gap-2">
                    <form action="" method="get">
                        <div class="input-group mt-3">
                            <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                                placeholder="Enter Search Key...">
                            <button type="submit" class=" btn bg-dark text-white"> <i
                                    class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </form>
                    <div class="d-flex justify-content-end">
                        <a href="{{ route('batch#directPage', $warehouse[0]->id) }}"
                            class="btn btn-info fs-16 fw-normal text-white mt-md-0 mt-2" style="line-height: 30px">Batch
                            အသစ် <br> ထည့်သွင်းရန်</a>
                    </div>
                </div>
            </div>
            <div class="default-table-area mx-minus-1 table-to-do-list">
                <div class="table-responsive">
                    <table class="table align-middle w-100">
                        <thead>
                            <tr>
                                <th class="fw-medium" scope="col">
                                    Batch ကုဒ်
                                </th>
                                <th class="fw-medium" scope="col">
                                    သီးနှံအမျိုးအစား
                                </th>
                                <th class="fw-medium" scope="col">
                                    အရည်အသွေးအဆင့်
                                </th>
                                <th class="fw-medium" scope="col">
                                    စုစုပေါင်းပမာဏ
                                </th>
                                <th class="fw-medium" scope="col">
                                    QR Code
                                </th>
                                <th class="fw-medium" scope="col">
                                    လုပ်ဆောင်ချက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($batchList->count() > 0)
                                @foreach ($batchList as $item)
                                    <tr>
                                        <td class="text-secondary">
                                            {{ $item->batch_code }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->crop_name }}
                                        </td>
                                        <td class="text-secondary">
                                            Grade {{ $item->grade_name }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->total_quantity }}
                                            @if ($item->unit == 'basket')
                                                တင်း
                                            @elseif ($item->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($item->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($item->unit == 'ton')
                                                တန်
                                            @endif
                                        </td>
                                        <td class="text-secondary">
                                            {!! QrCode::size(70)->generate(route('batch#detail', $item->id)) !!}
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end" style="gap: 12px;">
                                                <div class=" d-flex justify-content-center">
                                                    <a href="{{ route('batch#detail', $item->id) }}" class=" mx-1"><i
                                                            class="fa-solid fa-eye text-secondary fs-4"></i></a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class=" text-primary text-center">Batch မရှိသေးပါ</td>
                                </tr>
                            @endif


                        </tbody>
                    </table>
                </div>
                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span>{{ $batchList->links() }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
