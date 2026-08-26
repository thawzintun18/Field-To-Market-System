@extends('broker.layout.main')

@section('content')
    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <div class="d-flex align-items-center mb-1">
                    <div class="bg-primary rounded-3 p-2 me-2">
                        <i class="fa-solid fa-truck-fast text-white"></i>
                    </div>

                    <h4 class="fw-bold mb-0">
                        အော်ဒါ ပို့ဆောင်မှုများ
                    </h4>
                </div>

                <p class="text-muted mb-0 ms-1">
                    ပို့ဆောင်ပြီးစီးသော အော်ဒါများနှင့် ပို့ဆောင်ခ ပေးချေမှု
                </p>
            </div>

            <span class="badge bg-success px-3 py-2 fs-6">
                <i class="fa-solid fa-circle-check me-1"></i>
                ပို့ဆောင်ပြီး
            </span>

        </div>


        {{-- Summary --}}
        <div class="row g-3 mb-4">

            {{-- Total Orders --}}
            <div class="col-md-4">

                <div class="card border-0 shadow-sm h-100 overflow-hidden">

                    <div class="card-body d-flex align-items-center">

                        <div class="bg-primary rounded-3 p-3 me-3">
                            <i class="fa-solid fa-box-open fa-xl text-white"></i>
                        </div>

                        <div>
                            <small class="text-muted d-block mb-1">
                                ပို့ဆောင်ပြီး အော်ဒါ
                            </small>

                            <h3 class="fw-bold mb-0">
                                {{ enToMmNumber($orderShipments->count()) }}
                                <small class="fs-6 text-muted">
                                    အော်ဒါ
                                </small>
                            </h3>
                        </div>

                    </div>

                </div>

            </div>


            {{-- Total Quantity --}}
            <div class="col-md-4">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body d-flex align-items-center">

                        <div class="bg-success rounded-3 p-3 me-3">
                            <i class="fa-solid fa-weight-hanging fa-xl text-white"></i>
                        </div>

                        <div>

                            <small class="text-muted d-block mb-1">
                                စုစုပေါင်း ပို့ဆောင်သည့်ပမာဏ
                            </small>

                            <h3 class="fw-bold mb-0">

                                {{ enToMmNumber(number_format($orderShipments->sum('quantity_allocated'), 0)) }}
                                <small class="text-muted">

                                    @php
                                        $unit = $orderShipments->first()?->unit;
                                    @endphp

                                    @switch($unit)
                                        @case('basket')
                                            တင်း
                                        @break

                                        @case('viss')
                                            ပိဿာ
                                        @break

                                        @case('kg')
                                            ကီလိုဂရမ်
                                        @break

                                        @case('ton')
                                            တန်
                                        @break

                                        @default
                                            -
                                    @endswitch

                                </small>

                            </h3>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Total Delivery Fee --}}
            <div class="col-md-4">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body d-flex align-items-center">

                        <div class="bg-warning rounded-3 p-3 me-3">
                            <i class="fa-solid fa-money-bill-wave fa-xl text-white"></i>
                        </div>

                        <div>

                            <small class="text-muted d-block mb-1">
                                စုစုပေါင်း ပို့ဆောင်ခ
                            </small>

                            <h3 class="fw-bold mb-0">

                                {{ enToMmNumber(number_format($orderShipments->sum('delivery_fee'), 0)) }}

                                <small class="fs-6 text-muted">
                                    ကျပ်
                                </small>

                            </h3>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Section Title --}}
        <div class="d-flex align-items-center mb-3">

            <div class="bg-dark rounded-2 p-2 me-2">
                <i class="fa-solid fa-list-check text-white"></i>
            </div>

            <div>
                <h5 class="fw-bold mb-0">
                    ပို့ဆောင်ပြီးသော အော်ဒါများ
                </h5>

                <small class="text-muted">
                    ပို့ဆောင်မှု ပြီးဆုံးပြီး ပို့ဆောင်ခ ပေးချေရန်ရှိသော အော်ဒါများ
                </small>
            </div>

        </div>


        {{-- Order Shipment Cards --}}
        @forelse ($orderShipments as $item)
            <div class="card border-0 shadow-sm mb-4 overflow-hidden">

                {{-- Card Header --}}
                <div class="card-header bg-light border-0 py-3">

                    <div class="d-flex justify-content-between align-items-center">

                        <div class="d-flex align-items-center">

                            <div class="bg-primary rounded-2 p-2 me-2">
                                <i class="fa-solid fa-box text-white"></i>
                            </div>

                            <div>

                                <small class="text-muted d-block">
                                    ဝယ်သူအော်ဒါ
                                </small>

                                <h6 class="fw-bold mb-0">
                                    အော်ဒါ #{{ $item->buyer_order_id }}
                                </h6>

                            </div>

                        </div>


                        <div>

                            <span class="badge bg-success px-3 py-2">
                                <i class="fa-solid fa-circle-check me-1"></i>
                                ပို့ဆောင်ပြီး
                            </span>

                        </div>

                    </div>

                </div>


                <div class="card-body p-4">

                    <div class="row g-4">


                        {{-- Crop & Quantity --}}
                        <div class="col-lg-3">

                            <div class="border rounded-3 p-3 h-100">

                                <small class="text-muted d-block mb-2">
                                    ကုန်ပစ္စည်း
                                </small>

                                <h6 class="fw-bold mb-3">
                                    <i class="fa-solid fa-seedling text-success me-1"></i>
                                    {{ $item->crop_name }}
                                </h6>


                                <small class="text-muted d-block mb-1">
                                    ပို့ဆောင်သည့် ပမာဏ
                                </small>

                                <h5 class="fw-bold mb-0">

                                    {{ enToMmNumber(number_format($item->quantity_allocated, 3)) }}

                                    <small class="text-muted fs-6">
                                        {{ $item->unit }}
                                    </small>

                                </h5>

                            </div>

                        </div>


                        {{-- Driver --}}
                        <div class="col-lg-3">

                            <div class="border rounded-3 p-3 h-100">

                                <small class="text-muted d-block mb-2">
                                    ယာဉ်မောင်းအချက်အလက်
                                </small>

                                <h6 class="fw-bold mb-2">

                                    <i class="fa-solid fa-user text-primary me-1"></i>

                                    {{ $item->driver_name }}

                                </h6>

                                <div class="small text-muted mb-2">

                                    <i class="fa-solid fa-phone me-1"></i>

                                    {{ $item->driver_phone }}

                                </div>

                                <div class="small text-muted">

                                    <i class="fa-solid fa-car me-1"></i>

                                    ယာဉ်နံပါတ် -

                                    <strong class="text-dark">
                                        {{ $item->vehicle_number }}
                                    </strong>

                                </div>

                            </div>

                        </div>


                        {{-- Route --}}
                        <div class="col-lg-3">

                            <div class="border rounded-3 p-3 h-100">

                                <small class="text-muted d-block mb-3">
                                    ပို့ဆောင်ရာ လမ်းကြောင်း
                                </small>

                                <div class="d-flex align-items-start mb-2">

                                    <i class="fa-solid fa-circle-dot text-danger mt-1 me-2"></i>

                                    <div class="small">
                                        <span class="text-muted d-block">
                                            စတင်ရာ
                                        </span>

                                        <strong>
                                            {{ $item->from_location ?? '-' }}
                                        </strong>
                                    </div>

                                </div>


                                <div class="ms-1 border-start" style="height: 15px;">
                                </div>


                                <div class="d-flex align-items-start mt-2">

                                    <i class="fa-solid fa-location-dot text-success mt-1 me-2"></i>

                                    <div class="small">

                                        <span class="text-muted d-block">
                                            ပို့ဆောင်ရာ
                                        </span>

                                        <strong>
                                            {{ $item->to_location ?? '-' }}
                                        </strong>

                                    </div>

                                </div>


                                @if ($item->distance_km !== null)
                                    <div class="mt-3 pt-2 border-top">

                                        <small class="text-muted">

                                            <i class="fa-solid fa-route me-1"></i>

                                            အကွာအဝေး

                                        </small>

                                        <strong class="ms-1">

                                            {{ enToMmNumber(number_format($item->distance_km, 2)) }}

                                            ကီလိုမီတာ

                                        </strong>

                                    </div>
                                @endif

                            </div>

                        </div>


                        {{-- Delivery Fee --}}
                        <div class="col-lg-3">

                            <div class="bg-warning-subtle border border-warning rounded-3 p-3 h-100">

                                <div class="d-flex justify-content-between align-items-start">

                                    <div>

                                        <small class="text-muted d-block mb-1">
                                            ပို့ဆောင်ခ
                                        </small>

                                        <h4 class="fw-bold text-dark mb-1">

                                            {{ enToMmNumber(number_format($item->delivery_fee ?? 0, 0)) }}

                                        </h4>

                                        <span class="text-muted">
                                            မြန်မာကျပ်
                                        </span>

                                    </div>

                                    <div class="bg-warning rounded-circle p-2">

                                        <i class="fa-solid fa-money-bill-wave text-white"></i>

                                    </div>

                                </div>


                                <hr>


                                <div class="d-flex align-items-center mb-3">

                                    <i class="fa-solid fa-circle-check text-success me-2"></i>

                                    <span class="small fw-semibold">
                                        ပို့ဆောင်မှု နှစ်ခုလုံး ပြီးစီးပါပြီ
                                    </span>

                                </div>


                                {{-- <a href="{{ route('broker#shipment#deliveryFee', $item->shipment_id) }}"
                                    class="btn btn-primary w-100">
                                    <i class="fa-solid fa-money-bill-wave me-1"></i>
                                    ပို့ဆောင်ခ ပေးချေရန်
                                </a> --}}
                                @if ($item->shipment_delivery_fee_status === 'unpaid')
                                    <a href="{{ route('broker#shipment#deliveryFee', $item->shipment_id) }}"
                                        class="btn btn-success w-100">

                                        <i class="fa-solid fa-money-bill-transfer me-2"></i>

                                        ပို့ဆောင်ခ ပေးချေရန်

                                    </a>
                                @elseif ($item->shipment_delivery_fee_status === 'paid')
                                    <span class="badge bg-success rounded-pill px-3 py-2">

                                        <i class="fa-solid fa-circle-check me-1"></i>

                                        ပို့ဆောင်ခ ပေးချေပြီး

                                    </span>
                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            {{-- Empty State --}}
            <div class="card border-0 shadow-sm">

                <div class="card-body text-center py-5">

                    <div class="bg-light rounded-circle d-inline-flex p-4 mb-3">

                        <i class="fa-solid fa-truck-ramp-box fa-3x text-muted"></i>

                    </div>

                    <h5 class="fw-bold">
                        ပို့ဆောင်ပြီးသော အော်ဒါ မရှိသေးပါ
                    </h5>

                    <p class="text-muted mb-0">
                        လက်ရှိတွင် ပို့ဆောင်ခ ပေးချေရန်
                        အော်ဒါ မရှိသေးပါ။
                    </p>

                </div>

            </div>
        @endforelse

    </div>
@endsection
