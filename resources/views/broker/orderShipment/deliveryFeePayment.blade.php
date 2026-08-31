@extends('broker.layout.main')

@section('content')
    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="mb-4">

            <h4 class="fw-bold mb-1">

                <i class="fa-solid fa-money-bill-wave text-primary me-2"></i>

                ပို့ဆောင်ခ ပေးချေခြင်း

            </h4>

            <p class="text-muted mb-0">
                Shipment အတွက် ကျသင့်သော ပို့ဆောင်ခကို ပေးချေပါ။
            </p>

        </div>


        <div class="row justify-content-center">

            <div class="col-xl-8 col-lg-10">

                <div class="card border-0 shadow-sm">

                    {{-- Card Header --}}
                    <div class="card-header bg-white py-3">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <h5 class="fw-bold mb-1">
                                    ပို့ဆောင်ခ ပေးချေမှု
                                </h5>

                                <small class="text-muted">
                                    Shipment #{{ $shipment->shipment_id }}
                                </small>

                            </div>

                            <span class="badge bg-warning text-dark px-3 py-2">
                                ပေးချေရန်
                            </span>

                        </div>

                    </div>


                    <div class="card-body p-4">


                        {{-- Delivery Fee --}}
                        <div class="text-center mb-4">

                            <small class="text-muted">
                                ကျသင့်ငွေ
                            </small>

                            <h1 class="fw-bold text-primary mt-2 mb-0">

                                {{ number_format($shipment->delivery_fee, 0) }}

                                <span class="fs-5">
                                    ကျပ်
                                </span>

                            </h1>

                        </div>


                        <hr>


                        {{-- Shipment Information --}}
                        <h6 class="fw-bold mb-3">

                            <i class="fa-solid fa-truck me-2 text-primary"></i>

                            Shipment အချက်အလက်

                        </h6>


                        <div class="row g-3 mb-4">

                            {{-- Driver --}}
                            <div class="col-md-6">

                                <div class="border rounded p-3 h-100">

                                    <small class="text-muted d-block">
                                        ယာဉ်မောင်း
                                    </small>

                                    <span class="fw-semibold">

                                        {{ $shipment->driver_name ?? '-' }}

                                    </span>

                                </div>

                            </div>


                            {{-- Phone --}}
                            <div class="col-md-6">

                                <div class="border rounded p-3 h-100">

                                    <small class="text-muted d-block">
                                        ဖုန်းနံပါတ်
                                    </small>

                                    <span class="fw-semibold">

                                        {{ $shipment->driver_phone ?? '-' }}

                                    </span>

                                </div>

                            </div>


                            {{-- Vehicle --}}
                            <div class="col-md-6">

                                <div class="border rounded p-3 h-100">

                                    <small class="text-muted d-block">
                                        ယာဉ်နံပါတ်
                                    </small>

                                    <span class="fw-semibold">

                                        {{ $shipment->vehicle_number ?? '-' }}

                                    </span>

                                </div>

                            </div>


                            {{-- Quantity --}}
                            <div class="col-md-6">

                                <div class="border rounded p-3 h-100">

                                    <small class="text-muted d-block">
                                        ပို့ဆောင်သည့်ပမာဏ
                                    </small>

                                    <span class="fw-semibold">

                                        {{ $shipment->quantity_shipped }}

                                    </span>

                                </div>

                            </div>

                        </div>


                        {{-- Route --}}
                        <div class="border rounded p-3 mb-4">

                            <small class="text-muted d-block mb-2">
                                ပို့ဆောင်မည့်လမ်းကြောင်း
                            </small>

                            <div class="d-flex align-items-center gap-2">

                                <i class="fa-solid fa-location-dot text-danger"></i>

                                <span class="fw-semibold">
                                    {{ $shipment->from_location ?? '-' }}
                                </span>

                                <i class="fa-solid fa-arrow-right text-muted mx-2"></i>

                                <i class="fa-solid fa-location-dot text-success"></i>

                                <span class="fw-semibold">
                                    {{ $shipment->to_location ?? '-' }}
                                </span>

                            </div>

                        </div>


                        {{-- Payment Form --}}
                        <form action="{{ route('broker#shipment#storeDeliveryFeePayment', $shipment->id) }}" method="POST">

                            @csrf


                            {{-- Amount --}}
                            <div class="mb-3">

                                <label class="form-label fw-semibold">
                                    ပေးချေရမည့် ပမာဏ
                                </label>

                                <div class="input-group">

                                    <input type="text" class="form-control form-control-lg"
                                        value="{{ number_format($shipment->delivery_fee, 0) }}" readonly>

                                    <span class="input-group-text">
                                        ကျပ်
                                    </span>

                                </div>

                            </div>


                            {{-- Payment Method --}}
                            <div class="mb-4">

                                <label class="form-label fw-semibold">
                                    ငွေပေးချေမှုနည်းလမ်း
                                </label>

                                <select name="driver_payment_method_id" class="form-select" required>

                                    <option value="">
                                        ငွေပေးချေမှုနည်းလမ်း ရွေးပါ
                                    </option>

                                    @forelse ($paymentMethods as $method)
                                        <option value="{{ $method->id }}">

                                            {{ $method->method_type }}

                                            @if ($method->account_name)
                                                - {{ $method->account_name }}
                                            @endif

                                            @if ($method->account_number)
                                                ({{ $method->account_number }})
                                            @endif

                                        </option>

                                    @empty

                                        <option value="" disabled>
                                            Driver မှ ငွေပေးချေမှုနည်းလမ်း ထည့်သွင်းထားခြင်းမရှိပါ
                                        </option>
                                    @endforelse

                                </select>

                            </div>


                            {{-- Pay Button --}}
                            <div class="d-flex gap-2">

                                <a href="{{ route('broker#orderShipment#list') }}" class="btn btn-light w-50">

                                    <i class="fa-solid fa-arrow-left me-1"></i>

                                    ပြန်သွားမည်

                                </a>


                                <button type="submit" class="btn btn-primary w-50">

                                    <i class="fa-solid fa-money-bill-wave me-1"></i>

                                    ပေးချေမည်

                                </button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
