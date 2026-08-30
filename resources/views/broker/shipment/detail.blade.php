@extends('broker.layout.main')

@section('content')
    <div class="container-fluid py-4">

        {{-- =========================================================
        Page Header
    ========================================================== --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

            <div>

                <div class="d-flex align-items-center gap-2 mb-1">

                    <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center"
                        style="width: 45px; height: 45px;">

                        <i class="fa-solid fa-truck-fast fs-5"></i>

                    </div>

                    <div>

                        <h4 class="fw-bold mb-0">
                            Shipment အသေးစိတ်
                        </h4>

                        <small class="text-muted">
                            Shipment အမှတ် #{{ $shipment->id }}
                        </small>

                    </div>

                </div>

            </div>


            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">

                <i class="fa-solid fa-arrow-left me-1"></i>

                နောက်သို့

            </a>

        </div>



        {{-- =========================================================
        Status + Summary
    ========================================================== --}}
        <div class="row g-3 mb-4">

            {{-- Status --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">

                            <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center"
                                style="width: 42px; height: 42px;">

                                <i class="fa-solid fa-chart-simple"></i>

                            </div>

                            <div class="ms-3">

                                <small class="text-muted">
                                    လက်ရှိအခြေအနေ
                                </small>

                                <div class="fw-bold">
                                    Shipment Status
                                </div>

                            </div>

                        </div>


                        @switch($shipment->status)
                            @case('pending')
                                <span class="badge rounded-pill bg-warning text-dark px-3 py-2">

                                    <i class="fa-solid fa-clock me-1"></i>

                                    စောင့်ဆိုင်းနေသည်

                                </span>
                            @break

                            @case('shipped')
                                <span class="badge rounded-pill bg-primary px-3 py-2">

                                    <i class="fa-solid fa-box me-1"></i>

                                    ပို့ဆောင်ရန်ပြင်ဆင်ပြီး

                                </span>
                            @break

                            @case('inTransit')
                                <span class="badge rounded-pill bg-info text-dark px-3 py-2">

                                    <i class="fa-solid fa-truck-fast me-1"></i>

                                    ပို့ဆောင်နေဆဲ

                                </span>
                            @break

                            @case('delivered')
                                <span class="badge rounded-pill bg-success px-3 py-2">

                                    <i class="fa-solid fa-circle-check me-1"></i>

                                    ပို့ဆောင်ပြီး

                                </span>
                            @break

                            @case('rejected')
                                <span class="badge rounded-pill bg-danger px-3 py-2">

                                    <i class="fa-solid fa-ban me-1"></i>

                                    Driver မှ ငြင်းပယ်ထားသည်

                                </span>
                            @break

                            @case('cancelled')
                                <span class="badge rounded-pill bg-danger px-3 py-2">

                                    <i class="fa-solid fa-circle-xmark me-1"></i>

                                    ပယ်ဖျက်ထားသည်

                                </span>
                            @break

                            @default
                                <span class="badge rounded-pill bg-secondary px-3 py-2">

                                    {{ $shipment->status ?? 'မသိရှိပါ' }}

                                </span>
                        @endswitch

                    </div>

                </div>

            </div>


            {{-- Quantity --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">

                            <div class="rounded-3 bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center"
                                style="width: 42px; height: 42px;">

                                <i class="fa-solid fa-weight-hanging"></i>

                            </div>

                            <div class="ms-3">

                                <small class="text-muted">
                                    ပို့ဆောင်မည့်ပမာဏ
                                </small>

                                <div class="fw-bold">
                                    ကုန်ပစ္စည်းပမာဏ
                                </div>

                            </div>

                        </div>


                        <h4 class="fw-bold mb-0">

                            {{ enToMmNumber(number_format($shipment->quantity_shipped, 0)) ?? 0 }}

                            <small class="fs-6 text-muted">

                                {{-- {{ $shipment->unit ?? '' }} --}}
                                @if ($shipment->unit == 'basket')
                                    တင်း
                                @elseif ($shipment->unit == 'viss')
                                    ပိဿာ
                                @elseif ($shipment->unit == 'kg')
                                    ကီလိုဂရမ်
                                @elseif ($shipment->unit == 'ton')
                                    တန်
                                @endif

                            </small>

                        </h4>

                    </div>

                </div>

            </div>


            {{-- Distance --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">

                            <div class="rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center"
                                style="width: 42px; height: 42px;">

                                <i class="fa-solid fa-route"></i>

                            </div>

                            <div class="ms-3">

                                <small class="text-muted">
                                    ခရီးအကွာအဝေး
                                </small>

                                <div class="fw-bold">
                                    ပို့ဆောင်ရမည့်အကွာအဝေး
                                </div>

                            </div>

                        </div>


                        <h4 class="fw-bold mb-0">

                            {{ enToMmNumber(number_format($shipment->distance_km)) ?? 0 }}

                            <small class="fs-6 text-muted">
                                ကီလိုမီတာ
                            </small>

                        </h4>

                    </div>

                </div>

            </div>


            {{-- Delivery Fee --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex align-items-center mb-3">

                            <div class="rounded-3 bg-warning bg-opacity-10 text-warning d-flex align-items-center justify-content-center"
                                style="width: 42px; height: 42px;">

                                <i class="fa-solid fa-money-bill-wave"></i>

                            </div>

                            <div class="ms-3">

                                <small class="text-muted">
                                    ပို့ဆောင်ခ
                                </small>

                                <div class="fw-bold">
                                    Delivery Fee
                                </div>

                            </div>

                        </div>


                        <h4 class="fw-bold mb-0">

                            {{ enToMmNumber(number_format($shipment->delivery_fee)) ?? 0 }}

                            <small class="fs-6 text-muted">
                                ကျပ်
                            </small>

                        </h4>


                        <div class="mt-2">

                            @if ($shipment->delivery_fee_status === 'paid')
                                <span class="badge bg-success-subtle text-success">

                                    <i class="fa-solid fa-check me-1"></i>

                                    ပေးချေပြီး

                                </span>
                            @else
                                <span class="badge bg-warning-subtle text-warning">

                                    <i class="fa-solid fa-clock me-1"></i>

                                    မပေးချေရသေးပါ

                                </span>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- =========================================================
        Main Information
    ========================================================== --}}
        <div class="row g-4">


            {{-- =====================================================
            Shipment Information
        ====================================================== --}}
            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-4 px-4">

                        <div class="d-flex align-items-center">

                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 40px; height: 40px;">

                                <i class="fa-solid fa-box"></i>

                            </div>

                            <div class="ms-3">

                                <h6 class="fw-bold mb-0">
                                    Shipment အချက်အလက်
                                </h6>

                                <small class="text-muted">
                                    ပို့ဆောင်မှုနှင့် သက်ဆိုင်သော အချက်အလက်များ
                                </small>

                            </div>

                        </div>

                    </div>


                    <div class="card-body px-4">

                        <div class="row g-3">


                            <div class="col-md-6">

                                <div class="border rounded-3 p-3 h-100">

                                    <small class="text-muted d-block mb-1">
                                        Shipment အမှတ်
                                    </small>

                                    <strong>
                                        #{{ $shipment->id }}
                                    </strong>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="border rounded-3 p-3 h-100">

                                    <small class="text-muted d-block mb-1">
                                        သီးနှံအမည်
                                    </small>

                                    <strong>
                                        {{ $shipment->crop_name ?? '-' }}
                                    </strong>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="border rounded-3 p-3 h-100">

                                    <small class="text-muted d-block mb-1">
                                        လိုအပ်သောပမာဏ
                                    </small>

                                    <strong>

                                        {{ enToMmNumber(number_format($shipment->quantity_required, 0)) ?? '-' }}

                                        {{-- {{ $shipment->unit ?? '' }} --}}
                                        @if ($shipment->unit == 'basket')
                                            တင်း
                                        @elseif ($shipment->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($shipment->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($shipment->unit == 'ton')
                                            တန်
                                        @endif

                                    </strong>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="border rounded-3 p-3 h-100">

                                    <small class="text-muted d-block mb-1">
                                        ပို့ဆောင်မည့်ပမာဏ
                                    </small>

                                    <strong>

                                        {{ enToMmNumber(number_format($shipment->quantity_shipped, 0)) ?? '-' }}

                                        {{-- {{ $shipment->unit ?? '' }} --}}
                                        @if ($shipment->unit == 'basket')
                                            တင်း
                                        @elseif ($shipment->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($shipment->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($shipment->unit == 'ton')
                                            တန်
                                        @endif

                                    </strong>

                                </div>

                            </div>


                            <div class="col-12">

                                <div class="border rounded-3 p-3">

                                    <small class="text-muted d-block mb-1">
                                        အရည်အသွေးလိုအပ်ချက်
                                    </small>

                                    <strong>

                                        {{ $shipment->quality_requirement ?? 'သတ်မှတ်ထားခြင်းမရှိပါ' }}

                                    </strong>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="border rounded-3 p-3">

                                    <small class="text-muted d-block mb-1">
                                        လိုအပ်သည့်ရက်
                                    </small>

                                    <strong>

                                        {{ $shipment->needed_by_date ? \Carbon\Carbon::parse($shipment->needed_by_date)->format('d-m-Y') : '-' }}

                                    </strong>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="border rounded-3 p-3">

                                    <small class="text-muted d-block mb-1">
                                        ပို့ဆောင်ခ ပေးချေမှု
                                    </small>

                                    <strong>

                                        @if ($shipment->delivery_fee_status === 'paid')
                                            <span class="text-success">

                                                <i class="fa-solid fa-circle-check me-1"></i>

                                                ပေးချေပြီး

                                            </span>
                                        @else
                                            <span class="text-warning">

                                                <i class="fa-solid fa-clock me-1"></i>

                                                မပေးချေရသေးပါ

                                            </span>
                                        @endif

                                    </strong>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            {{-- =====================================================
            Driver Information
        ====================================================== --}}
            <div class="col-lg-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-white border-0 pt-4 px-4">

                        <div class="d-flex align-items-center">

                            <div class="bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 40px; height: 40px;">

                                <i class="fa-solid fa-user-tie"></i>

                            </div>

                            <div class="ms-3">

                                <h6 class="fw-bold mb-0">
                                    Driver အချက်အလက်
                                </h6>

                                <small class="text-muted">
                                    ပို့ဆောင်ပေးမည့် ယာဉ်မောင်းအချက်အလက်
                                </small>

                            </div>

                        </div>

                    </div>


                    <div class="card-body px-4">

                        @if ($shipment->driver_id)
                            <div class="row g-3">


                                <div class="col-12">

                                    <div class="bg-light rounded-3 p-3 d-flex align-items-center">

                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                                            >

                                            @if ($shipment->profile && file_exists(public_path('DriverImages/' . $shipment->profile)))

                                                <img src="{{ asset('DriverImages/' . $shipment->profile) }}"
                                                    alt="Profile"
                                                    class="rounded-circle"
                                                    style="width: 32px; height: 32px; object-fit: cover;">

                                            @else

                                                <i class="fa-solid fa-user fs-5" style="width: 50px; height: 50px;"></i>

                                            @endif

                                        </div>

                                        <div class="ms-3">

                                            <small class="text-muted">
                                                ယာဉ်မောင်းအမည်
                                            </small>

                                            <h6 class="fw-bold mb-0">

                                                {{ $shipment->driver_name ?? '-' }}

                                            </h6>

                                        </div>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="border rounded-3 p-3">

                                        <small class="text-muted d-block mb-1">
                                            ဖုန်းနံပါတ်
                                        </small>

                                        <strong>

                                            <i class="fa-solid fa-phone text-success me-1"></i>

                                            {{ $shipment->driver_phone ?? '-' }}

                                        </strong>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="border rounded-3 p-3">

                                        <small class="text-muted d-block mb-1">
                                            ယာဉ်နံပါတ်
                                        </small>

                                        <strong>

                                            <i class="fa-solid fa-car text-primary me-1"></i>

                                            {{ $shipment->vehicle_number ?? '-' }}

                                        </strong>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="border rounded-3 p-3">

                                        <small class="text-muted d-block mb-1">
                                            ယာဉ်အမျိုးအစား
                                        </small>

                                        <strong>

                                            {{ $shipment->vehicle_type ?? '-' }}

                                        </strong>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="border rounded-3 p-3">

                                        <small class="text-muted d-block mb-1">
                                            ယာဉ်အမှတ်တံဆိပ်
                                        </small>

                                        <strong>

                                            {{ $shipment->vehicle_brand ?? '-' }}

                                        </strong>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="border rounded-3 p-3">

                                        <small class="text-muted d-block mb-1">
                                            ယာဉ်မော်ဒယ်
                                        </small>

                                        <strong>

                                            {{ $shipment->vehicle_model ?? '-' }}

                                        </strong>

                                    </div>

                                </div>


                                <div class="col-md-6">

                                    <div class="border rounded-3 p-3">

                                        <small class="text-muted d-block mb-1">
                                            သယ်ဆောင်နိုင်သောပမာဏ
                                        </small>

                                        <strong>

                                            {{ enToMmNumber(number_format($shipment->load_capacity)) ?? '-' }}

                                            တန်

                                        </strong>

                                    </div>

                                </div>

                            </div>
                        @else
                            <div class="text-center py-5">

                                <div class="bg-warning bg-opacity-10 text-warning rounded-circle mx-auto mb-3 d-flex align-items-center justify-content-center"
                                    style="width: 65px; height: 65px;">

                                    <i class="fa-solid fa-user-slash fs-4"></i>

                                </div>

                                <h6 class="fw-bold">
                                    Driver သတ်မှတ်ထားခြင်း မရှိပါ
                                </h6>

                                <p class="text-muted small mb-0">

                                    ဒီ Shipment အတွက် Driver မသတ်မှတ်ရသေးပါ။

                                </p>

                            </div>
                        @endif

                    </div>

                </div>

            </div>



            {{-- =====================================================
            Delivery Route
        ====================================================== --}}
            <div class="col-12">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white border-0 pt-4 px-4">

                        <div class="d-flex align-items-center">

                            <div class="bg-danger bg-opacity-10 text-danger rounded-3 d-flex align-items-center justify-content-center"
                                style="width: 40px; height: 40px;">

                                <i class="fa-solid fa-route"></i>

                            </div>

                            <div class="ms-3">

                                <h6 class="fw-bold mb-0">
                                    ပို့ဆောင်မည့်လမ်းကြောင်း
                                </h6>

                                <small class="text-muted">
                                    ကုန်ပစ္စည်း စတင်သည့်နေရာမှ ရောက်ရှိမည့်နေရာအထိ
                                </small>

                            </div>

                        </div>

                    </div>


                    <div class="card-body px-4 pb-4">

                        <div class="row g-3">


                            {{-- From --}}
                            <div class="col-lg-6">

                                <div class="border rounded-3 p-4 h-100 position-relative">

                                    <div class="d-flex">

                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width: 42px; height: 42px;">

                                            <i class="fa-solid fa-location-dot"></i>

                                        </div>

                                        <div class="ms-3">

                                            <small class="text-success fw-bold">
                                                စတင်ပို့ဆောင်မည့်နေရာ
                                            </small>

                                            <div class="mt-2">

                                                {{ $shipment->from_location ?? 'သတ်မှတ်ထားခြင်းမရှိပါ' }}

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- To --}}
                            <div class="col-lg-6">

                                <div class="border rounded-3 p-4 h-100">

                                    <div class="d-flex">

                                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width: 42px; height: 42px;">

                                            <i class="fa-solid fa-flag-checkered"></i>

                                        </div>

                                        <div class="ms-3">

                                            <small class="text-danger fw-bold">
                                                ရောက်ရှိမည့်နေရာ
                                            </small>

                                            <div class="mt-2">

                                                {{ $shipment->to_location ?? 'သတ်မှတ်ထားခြင်းမရှိပါ' }}

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>


                        </div>

                    </div>

                </div>

            </div>



            {{-- =====================================================
            Rejected Information
        ====================================================== --}}
            @if ($shipment->status === 'rejected')
                <div class="col-12">

                    <div class="card border-0 shadow-sm border-start border-danger border-4">

                        <div class="card-body">

                            <div class="d-flex">

                                <div class="bg-danger bg-opacity-10 text-danger rounded-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                    style="width: 45px; height: 45px;">

                                    <i class="fa-solid fa-triangle-exclamation"></i>

                                </div>

                                <div class="ms-3">

                                    <h6 class="fw-bold text-danger mb-1">

                                        Shipment ငြင်းပယ်ထားခြင်း

                                    </h6>

                                    <p class="text-muted mb-1">

                                        Driver မှ ဒီ Shipment ကို ငြင်းပယ်ထားပါသည်။

                                    </p>

                                    @if (!empty($shipment->rejection_reason))
                                        <div class="mt-2">

                                            <span class="fw-semibold">
                                                ငြင်းပယ်ရသည့်အကြောင်းရင်း -
                                            </span>

                                            {{ $shipment->rejection_reason }}

                                        </div>
                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>

                </div>
            @endif


        </div>

    </div>
@endsection
