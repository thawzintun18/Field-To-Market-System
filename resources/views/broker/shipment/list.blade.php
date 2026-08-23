@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                သီးနှံဝယ်ယူမှုမှတ်တမ်းများ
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
                        <span class="text-secondary">
                            သီးနှံဝယ်ယူမှုမှတ်တမ်းများ
                        </span>
                    </li>
                </ol>
            </nav>
        </div>


        {{-- =========================
            Page Header
        ========================== --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

            <div>
                <h4 class="fw-bold mb-1">
                    <i class="fa-solid fa-truck-fast text-primary me-2"></i>
                    Shipment များ
                </h4>

                <p class="text-muted mb-0">
                    သင့် Buyer Order များအတွက် လုပ်ဆောင်ထားသော Shipment များ
                </p>
            </div>

        </div>


        {{-- =========================
            Summary Cards
        ========================== --}}
        <div class="row g-3 mb-4">

            {{-- Total --}}
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">

                        <div class="rounded-circle bg-primary bg-opacity-10
                                    text-primary d-flex align-items-center
                                    justify-content-center me-3"
                            style="width:55px; height:55px;">

                            <i class="fa-solid fa-truck fs-4"></i>

                        </div>

                        <div>
                            <p class="text-muted mb-1 small">
                                Shipment စုစုပေါင်း
                            </p>

                            <h4 class="fw-bold mb-0">
                                {{ enToMmNumber($shipments->total()) }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>


            {{-- Pending --}}
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">

                        <div class="rounded-circle bg-warning bg-opacity-10
                                    text-warning d-flex align-items-center
                                    justify-content-center me-3"
                            style="width:55px; height:55px;">

                            <i class="fa-solid fa-clock fs-4"></i>

                        </div>

                        <div>
                            <p class="text-muted mb-1 small">
                                စောင့်ဆိုင်းနေသည်
                            </p>

                            <h4 class="fw-bold mb-0">
                                {{ enToMmNumber($shipments->where('status', 'pending')->count()) }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>


            {{-- In Transit --}}
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">

                        <div class="rounded-circle bg-info bg-opacity-10
                                    text-info d-flex align-items-center
                                    justify-content-center me-3"
                            style="width:55px; height:55px;">

                            <i class="fa-solid fa-truck-moving fs-4"></i>

                        </div>

                        <div>
                            <p class="text-muted mb-1 small">
                                လမ်းခရီးတွင်
                            </p>

                            <h4 class="fw-bold mb-0">
                                {{ enToMmNumber($shipments->where('status', 'inTransit')->count()) }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>


            {{-- Delivered --}}
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center">

                        <div class="rounded-circle bg-success bg-opacity-10
                                    text-success d-flex align-items-center
                                    justify-content-center me-3"
                            style="width:55px; height:55px;">

                            <i class="fa-solid fa-circle-check fs-4"></i>

                        </div>

                        <div>
                            <p class="text-muted mb-1 small">
                                ပို့ဆောင်ပြီး
                            </p>

                            <h4 class="fw-bold mb-0">
                                {{ enToMmNumber($shipments->where('status', 'delivered')->count()) }}
                            </h4>
                        </div>

                    </div>
                </div>
            </div>

        </div>


        {{-- =========================
            Shipment List
        ========================== --}}
        <div class="card border-0 shadow-sm">

            {{-- Card Header --}}
            <div class="card-header bg-white border-0 py-3">

                <div class="d-flex flex-wrap justify-content-between
                            align-items-center">

                    <div>
                        <h5 class="fw-bold mb-1">
                            Shipment List
                        </h5>

                        <small class="text-muted">
                            သင့် Order များအတွက် ပို့ဆောင်မှုအခြေအနေ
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
                                    ပို့ဆောင်သည့် ပမာဏ
                                </th>

                                <th>
                                    ယာဉ်မောင်း
                                </th>

                                <th>
                                    ယာဉ်အမျိုးအစား
                                </th>

                                <th>
                                    စတင်ရာနေရာ
                                </th>

                                <th>
                                    ပို့ဆောင်မည့်နေရာ
                                </th>

                                <th>
                                    ခရီးအကွာအဝေး
                                </th>

                                <th>
                                    ပို့ဆောင်ခ
                                </th>

                                <th>
                                    အခြေအနေ
                                </th>

                                <th class="text-center pe-4">
                                    လုပ်ဆောင်ချက်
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
                                                style="width:38px; height:38px;">

                                                <i class="fa-solid fa-seedling"></i>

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

                                        <span class="fw-semibold">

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
                                            <div>
                                                <span class="fw-semibold">
                                                    {{ $shipment->driver_name }}
                                                </span>
                                            </div>

                                            @if ($shipment->driver_phone)
                                                <small class="text-muted">
                                                    <i class="fa-solid fa-phone me-1"></i>
                                                    {{ $shipment->driver_phone }}
                                                </small>
                                            @endif
                                        @else
                                            <span class="text-muted">
                                                Driver မသတ်မှတ်ရသေးပါ
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Vehicle --}}
                                    <td>

                                        @if ($shipment->vehicle_number)
                                            <span class="fw-semibold">
                                                {{ $shipment->vehicle_number }}
                                            </span>

                                            <br>

                                            <small class="text-muted">

                                                {{ $shipment->vehicle_type }}

                                                @if ($shipment->vehicle_brand)
                                                    · {{ $shipment->vehicle_brand }}
                                                @endif

                                            </small>
                                        @else
                                            -
                                        @endif

                                    </td>


                                    {{-- From --}}
                                    <td style="min-width:180px;">

                                        <span class="text-muted small">
                                            <i
                                                class="fa-solid fa-location-dot
                                                      text-danger me-1"></i>

                                            {{ $shipment->from_location ?? '-' }}
                                        </span>

                                    </td>


                                    {{-- To --}}
                                    <td style="min-width:180px;">

                                        <span class="text-muted small">
                                            <i
                                                class="fa-solid fa-location-dot
                                                      text-success me-1"></i>

                                            {{ $shipment->to_location ?? '-' }}
                                        </span>

                                    </td>


                                    {{-- Distance --}}
                                    <td>

                                        @if ($shipment->distance_km !== null)
                                            <span class="fw-semibold">
                                                {{ enToMmNumber(number_format($shipment->distance_km, 0)) }}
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

                                                    <i class="fa-solid fa-truck-moving me-1"></i>

                                                    ပို့ဆောင်နေဆဲ

                                                </span>
                                            @break

                                            @case('delivered')
                                                <span class="badge rounded-pill bg-success px-3 py-2">

                                                    <i class="fa-solid fa-circle-check me-1"></i>

                                                    ပို့ဆောင်ပြီး

                                                </span>
                                            @break

                                            {{-- Rejected --}}
                                            @case('rejected')
                                                <span class="badge rounded-pill bg-danger px-3 py-2">

                                                    <i class="fa-solid fa-ban me-1"></i>

                                                    Driver မှ ငြင်းပယ်ထားသည်

                                                </span>
                                            @break

                                            @case('cancelled')
                                                <span class="badge rounded-pill bg-danger px-3 py-2">

                                                    <i class="fa-solid fa-circle-xmark me-1"></i>

                                                    ပယ်ဖျက်လိုက်သည်

                                                </span>
                                            @break

                                            @default
                                                <span class="badge rounded-pill bg-secondary px-3 py-2">

                                                    {{ $shipment->status ?? 'Unknown' }}

                                                </span>
                                        @endswitch

                                    </td>


                                    {{-- Action --}}
                                    <td class="text-center pe-4">

                                        <div class=" d-flex justify-content-center">
                                            <div>
                                                {{-- View Shipment --}}
                                                <a href="{{ route(
                                                        'broker#shipment#detail',
                                                        $shipment->id
                                                    ) }}" class="btn btn-outline-primary btn-sm" title="View Shipment">

                                                    <i class="fa-solid fa-eye"></i>

                                                </a>
                                            </div>


                                            <div class=" ms-1">
                                                @if ($shipment->status === 'rejected')

                                                <a
                                                    href="{{ route('broker#driverList', [
                                                        'buyerOrderId' => $shipment->buyer_order_id,
                                                        'shipmentId'   => $shipment->id,
                                                    ]) }}"
                                                    class="btn btn-warning btn-sm">
                                                    ReAssign

                                                </a>

                                            @endif
                                            </div>
                                        </div>

                                    </td>

                                </tr>

                                @empty

                                    <tr>

                                        <td colspan="11" class="text-center py-5">

                                            <div class="text-muted">

                                                <i
                                                    class="fa-solid fa-truck
                                                      fa-3x mb-3 opacity-50"></i>

                                                <h6 class="fw-semibold">
                                                    Shipment မရှိသေးပါ
                                                </h6>

                                                <p class="mb-0 small">
                                                    သင့် Order အတွက် Shipment
                                                    လုပ်ထားသော မှတ်တမ်းမရှိသေးပါ။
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
