@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ဝယ်ယူအော်ဒါစာရင်း </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ဝယ်ယူအော်ဒါစာရင်း</li>
                </ol>
            </nav>
        </div>
        <hr>

        {{-- =========================
            Page Header
        ========================== --}}
        <div class="d-flex justify-content-between align-items-center
                    flex-wrap gap-2 mb-4 mt-1">

            <div>
                <h3 class="mb-1 fw-bold">
                    <i class="ri-truck-line text-primary me-2"></i>
                    ပို့ဆောင်မှုမှတ်တမ်း
                </h3>

                <p class="text-muted mb-0">
                    သင့် Order များအတွက် ပို့ဆောင်မှုအခြေအနေများကို
                    ကြည့်ရှုနိုင်ပါသည်။
                </p>
            </div>

            {{-- Breadcrumb --}}
            <nav aria-label="breadcrumb">

                <ol class="breadcrumb align-items-center mb-0 lh-1">

                    <li class="breadcrumb-item">

                        <a class="d-flex align-items-center text-decoration-none" href="{{ route('buyer#dashboard') }}">

                            <i class="ri-home-8-line fs-15 text-primary me-1"></i>

                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>

                        </a>

                    </li>

                    <li aria-current="page" class="breadcrumb-item active">

                        <span class="text-secondary">
                            ပို့ဆောင်မှုမှတ်တမ်း
                        </span>

                    </li>

                </ol>

            </nav>

        </div>


        {{-- =========================
            Shipment Summary
        ========================== --}}
        <div class="row g-3 mb-4">

            {{-- Total Shipment --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between
                                    align-items-center">

                            <div>

                                <span class="text-muted small">
                                    Shipment စုစုပေါင်း
                                </span>

                                <h3 class="fw-bold mt-2 mb-0">
                                    {{ enToMmNumber($shipments->total()) }}
                                </h3>

                            </div>

                            <div class="rounded-circle
                                    bg-primary bg-opacity-10
                                    text-primary
                                    d-flex align-items-center
                                    justify-content-center"
                                style="width:55px;height:55px;">

                                <i class="fa-solid fa-truck fs-4"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Pending --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between
                                    align-items-center">

                            <div>

                                <span class="text-muted small">
                                    စောင့်ဆိုင်းနေသည်
                                </span>

                                <h3 class="fw-bold mt-2 mb-0">
                                    {{ enToMmNumber($shipments->where('status', 'pending')->count()) }}
                                </h3>

                            </div>

                            <div class="rounded-circle
                                        bg-warning bg-opacity-10
                                        text-warning
                                        d-flex align-items-center
                                        justify-content-center"
                                style="width:55px;height:55px;">

                                <i class="fa-solid fa-clock fs-4"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- In Transit --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between
                                    align-items-center">

                            <div>

                                <span class="text-muted small">
                                    ပို့ဆောင်နေဆဲ
                                </span>

                                <h3 class="fw-bold mt-2 mb-0">
                                    {{-- {{ $shipments->where('status', 'inTransit')->count() }} --}}
                                    {{ enToMmNumber($shipments->where('status', 'inTransit')->count()) }}
                                </h3>

                            </div>

                            <div class="rounded-circle
                                        bg-info bg-opacity-10
                                        text-info
                                        d-flex align-items-center
                                        justify-content-center"
                                style="width:55px;height:55px;">

                                <i class="fa-solid fa-truck-fast fs-4"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Delivered --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between
                                    align-items-center">

                            <div>

                                <span class="text-muted small">
                                    ပို့ဆောင်ပြီး
                                </span>

                                <h3 class="fw-bold mt-2 mb-0">
                                    {{ enToMmNumber($shipments->where('status', 'delivered')->count()) }}
                                </h3>

                            </div>

                            <div class="rounded-circle
                                        bg-success bg-opacity-10
                                        text-success
                                        d-flex align-items-center
                                        justify-content-center"
                                style="width:55px;height:55px;">

                                <i class="fa-solid fa-circle-check fs-4"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- =========================
            Shipment Card
        ========================== --}}
        <div class="card border-0 shadow-sm">

            {{-- Header --}}
            <div class="card-header bg-white border-0 py-3">

                <div class="d-flex justify-content-between
                            align-items-center flex-wrap gap-2">

                    <div>

                        <h5 class="fw-bold mb-1">
                            <i class="ri-route-line text-primary me-1"></i>
                            Shipment များ
                        </h5>

                        <small class="text-muted">
                            သင့် Order များ၏ လက်ရှိပို့ဆောင်မှုအခြေအနေ
                        </small>

                    </div>

                </div>

            </div>


            {{-- Table --}}
            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th class="ps-4">
                                    စဉ်
                                </th>

                                <th>
                                    သီးနှံ
                                </th>

                                <th>
                                    ပို့ဆောင်သည့်ပမာဏ
                                </th>

                                <th>
                                    ယာဉ်မောင်း
                                </th>

                                <th>
                                    ယာဉ်
                                </th>

                                <th>
                                    လမ်းကြောင်း
                                </th>

                                <th>
                                    အကွာအဝေး
                                </th>

                                <th>
                                    ပို့ဆောင်ခ
                                </th>

                                <th>
                                    အခြေအနေ
                                </th>

                                <th>
                                    ရက်စွဲ
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse ($shipments as $key => $shipment)
                                <tr>

                                    {{-- Number --}}
                                    <td class="ps-4 fw-semibold">
                                        {{ enToMmNumber($shipments->firstItem() + $key) }}
                                    </td>


                                    {{-- Crop --}}
                                    <td>

                                        <div class="d-flex align-items-center">

                                            <div class="rounded-circle
                                                        bg-success bg-opacity-10
                                                        text-success
                                                        d-flex align-items-center
                                                        justify-content-center me-2"
                                                style="width:40px;height:40px;">

                                                <i class="fa-solid fa-leaf fs-5"></i>

                                            </div>

                                            <div>

                                                <span class="fw-semibold">
                                                    {{ $shipment->crop_name ?? '-' }}
                                                </span>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- Quantity --}}
                                    <td>

                                        <span class="fw-bold">

                                            {{ enToMmNumber(number_format($shipment->quantity_shipped, 0)) }}

                                        </span>

                                        <small class="text-muted">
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

                                    </td>


                                    {{-- Driver --}}
                                    <td>

                                        @if ($shipment->driver_name)
                                            <div class="fw-semibold">

                                                {{ $shipment->driver_name }}

                                            </div>

                                            @if ($shipment->driver_phone)
                                                <small class="text-muted">

                                                    <i class="ri-phone-line me-1"></i>

                                                    {{ $shipment->driver_phone }}

                                                </small>
                                            @endif
                                        @else
                                            <span class="text-muted">
                                                မသတ်မှတ်ရသေးပါ
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Vehicle --}}
                                    <td>

                                        @if ($shipment->vehicle_number)
                                            <div class="fw-semibold">

                                                {{ $shipment->vehicle_number }}

                                            </div>

                                            <small class="text-muted">

                                                {{ $shipment->vehicle_type }}

                                                @if ($shipment->vehicle_brand)
                                                    · {{ $shipment->vehicle_brand }}
                                                @endif

                                            </small>
                                        @else
                                            <span class="text-muted">
                                                -
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Route --}}
                                    <td style="min-width:230px;">

                                        <div class="small">

                                            {{-- From --}}
                                            <div class="d-flex align-items-start mb-1">

                                                <i
                                                    class="ri-map-pin-line
                                                          text-danger me-2 mt-1"></i>

                                                <span>
                                                    {{ $shipment->from_location ?? '-' }}
                                                </span>

                                            </div>


                                            {{-- Line --}}
                                            <div class="ms-1 text-muted"
                                                style="height:12px;
                                                        border-left:1px dashed #adb5bd;">
                                            </div>


                                            {{-- To --}}
                                            <div class="d-flex align-items-start">

                                                <i
                                                    class="ri-map-pin-fill
                                                          text-success me-2 mt-1"></i>

                                                <span>
                                                    {{ $shipment->to_location ?? '-' }}
                                                </span>

                                            </div>

                                        </div>

                                    </td>


                                    {{-- Distance --}}
                                    <td>

                                        @if ($shipment->distance_km !== null)
                                            <span class="fw-semibold">

                                                {{-- {{ number_format($shipment->distance_km, 2) }} --}}
                                                {{ enToMmNumber(number_format($shipment->quantity_shipped, 0)) }}

                                            </span>

                                            <small class="text-muted">
                                                km
                                            </small>
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- Delivery Fee --}}
                                    <td>

                                        @if ($shipment->delivery_fee !== null)
                                            <span class="fw-semibold">

                                                {{ enToMmNumber(number_format($shipment->delivery_fee, 0)) }}

                                            </span>

                                            <small class="text-muted">
                                                ကျပ်
                                            </small>
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @switch($shipment->status)
                                            @case('pending')
                                                <span
                                                    class="badge rounded-pill
                                                             bg-warning text-dark
                                                             px-3 py-2">

                                                    <i class="ri-time-line me-1"></i>

                                                    စောင့်ဆိုင်နေသည်

                                                </span>
                                            @break

                                            @case('shipped')
                                                <span
                                                    class="badge rounded-pill
                                                             bg-primary
                                                             px-3 py-2">

                                                    <i class="ri-box-3-line me-1"></i>

                                                    ပို့ဆောင်ရန်ပြင်ဆင်ပြီး

                                                </span>
                                            @break

                                            @case('inTransit')
                                                <span
                                                    class="badge rounded-pill
                                                             bg-info text-dark
                                                             px-3 py-2">

                                                    <i class="ri-truck-line me-1"></i>

                                                    ပို့ဆောင်နေဆဲ

                                                </span>
                                            @break

                                            @case('delivered')
                                                <span
                                                    class="badge rounded-pill
                                                             bg-success
                                                             px-3 py-2">

                                                    <i class="ri-checkbox-circle-line me-1"></i>

                                                    ပို့ဆောင်ပြီး

                                                </span>
                                            @break

                                            @case('cancelled')
                                                <span
                                                    class="badge rounded-pill
                                                             bg-danger
                                                             px-3 py-2">

                                                    <i class="ri-close-circle-line me-1"></i>

                                                    ပယ်ဖျက်ပြီး

                                                </span>
                                            @break

                                            @default
                                                <span
                                                    class="badge rounded-pill
                                                             bg-secondary
                                                             px-3 py-2">

                                                    {{ $shipment->status ?? '-' }}

                                                </span>
                                        @endswitch

                                    </td>


                                    {{-- Date --}}
                                    <td>

                                        <span class="text-muted small">

                                            {{ enToMmNumber($shipment->created_at ? \Carbon\Carbon::parse($shipment->created_at)->format('d-m-Y') : '-' ) }}

                                        </span>

                                    </td>

                                </tr>

                                @empty

                                    <tr>

                                        <td colspan="10" class="text-center py-5">

                                            <div class="text-muted">

                                                <div class="mb-3">

                                                    <i class="ri-truck-line"
                                                        style="font-size:55px;
                                                          opacity:.25;">
                                                    </i>

                                                </div>

                                                <h6 class="fw-bold">
                                                    Shipment မရှိသေးပါ
                                                </h6>

                                                <p class="mb-0 small">
                                                    သင့် Order များအတွက်
                                                    ပို့ဆောင်မှုမှတ်တမ်း
                                                    မရှိသေးပါ။
                                                </p>

                                            </div>

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>


                {{-- Pagination --}}
                @if ($shipments->hasPages())
                    <div class="card-footer bg-white border-0 py-3">

                        <div class="d-flex justify-content-end">

                            {{ $shipments->links() }}

                        </div>

                    </div>
                @endif

            </div>

        </div>



        </div>
    @endsection
