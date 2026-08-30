@extends('driver.layouts.main')

@section('content')
    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h4 class="fw-bold mb-1">

                    <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>

                    ပို့ဆောင်မှုမှတ်တမ်း

                </h4>

                <p class="text-muted mb-0">
                    ပြီးဆုံးခဲ့သော ပို့ဆောင်မှုများ
                </p>

            </div>

        </div>


        {{-- Summary --}}
        <div class="row mb-4">

            <div class="col-md-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <small class="text-muted">
                                    စုစုပေါင်း ပို့ဆောင်မှု
                                </small>

                                <h3 class="fw-bold mb-0">
                                    {{ enToMmNumber($histories->count()) }}
                                </h3>

                            </div>

                            <div class="bg-success bg-opacity-10
                                    rounded-circle p-3">

                                <i
                                    class="fa-solid fa-circle-check
                                      text-success fs-4"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <small class="text-muted">
                                    စုစုပေါင်းအကွာအဝေး
                                </small>

                                <h4 class="fw-bold mb-0">

                                    {{ enToMmNumber(number_format($histories->sum('distance_km'), 2)) }}

                                    <small class="fs-6">
                                        ကီလိုမီတာ
                                    </small>

                                </h4>

                            </div>

                            <div class="bg-primary bg-opacity-10
                                    rounded-circle p-3">

                                <i class="fa-solid fa-road
                                      text-primary fs-4"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-md-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center">

                            <div>

                                <small class="text-muted">
                                    စုစုပေါင်း ပို့ဆောင်ခ
                                </small>

                                <h4 class="fw-bold text-success mb-0">

                                    {{ enToMmNumber(number_format($histories->sum('delivery_fee'))) }}

                                    <small class="fs-6">
                                        ကျပ်
                                    </small>

                                </h4>

                            </div>

                            <div class="bg-success bg-opacity-10
                                    rounded-circle p-3">

                                <i
                                    class="fa-solid fa-money-bill-wave
                                      text-success fs-4"></i>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Delivery History --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 pt-4 px-4">

                <h5 class="fw-bold mb-0">

                    <i class="fa-solid fa-list text-primary me-2"></i>

                    ပို့ဆောင်မှုမှတ်တမ်း

                </h5>

            </div>


            <div class="card-body px-4">

                @forelse ($histories as $item)
                    <div class="border rounded p-3 mb-3">

                        <div class="row align-items-center">

                            {{-- Shipment --}}
                            <div class="col-lg-2 mb-3 mb-lg-0">

                                <small class="text-muted d-block">
                                    ပို့ဆောင်မှု
                                </small>

                                <span class="fw-bold">

                                    #SH-{{ $item->shipment_id }}

                                </span>

                                <small class="text-muted d-block mt-1">

                                    Order #BO-{{ $item->buyer_order_id }}

                                </small>

                            </div>


                            {{-- Crop --}}
                            <div class="col-lg-2 mb-3 mb-lg-0">

                                <small class="text-muted d-block">
                                    သီးနှံ
                                </small>

                                <span class="fw-semibold">

                                    <i
                                        class="fa-solid fa-wheat-awn
                                          text-warning me-1"></i>

                                    {{ $item->crop_name }}

                                </span>

                            </div>


                            {{-- Quantity --}}
                            <div class="col-lg-2 mb-3 mb-lg-0">

                                <small class="text-muted d-block">
                                    ပမာဏ
                                </small>

                                <span class="fw-semibold">

                                    {{ enToMmNumber(number_format($item->quantity_shipped, 0)) }}

                                    {{-- {{ $item->unit }} --}}
                                    @if ($item->unit == 'basket')
                                                တင်း
                                            @elseif ($item->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($item->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($item->unit == 'ton')
                                                တန်
                                            @endif

                                </span>

                            </div>


                            {{-- Destination --}}
                            <div class="col-lg-2 mb-3 mb-lg-0">

                                <small class="text-muted d-block">
                                    ပို့ဆောင်ရာနေရာ
                                </small>

                                <span class="fw-semibold">

                                    <i
                                        class="fa-solid fa-location-dot
                                          text-success me-1"></i>

                                    {{ $item->to_location }}

                                </span>

                            </div>


                            {{-- Fee --}}
                            <div class="col-lg-2 mb-3 mb-lg-0">

                                <small class="text-muted d-block">
                                    ပို့ဆောင်ခ
                                </small>

                                <span class="fw-bold text-success">

                                    {{ enToMmNumber(number_format($item->delivery_fee ?? 0)) }}

                                    ကျပ်

                                </span>

                                <small class="d-block mt-1">

                                    @if ($item->delivery_fee_status == 'paid')
                                        <span class="badge bg-success">
                                            ငွေပေးချေပြီး
                                        </span>
                                    @else
                                        <span class="badge bg-warning text-dark">
                                            ငွေမပေးချေရသေး
                                        </span>
                                    @endif

                                </small>

                            </div>


                            {{-- Action --}}
                            <div class="col-lg-2">

                                <a href="{{ route('driver#shipment#detail', $item->shipment_id) }}"
                                    class="btn btn-outline-primary btn-sm w-100">

                                    <i class="fa-solid fa-eye me-1"></i>

                                    အသေးစိတ်

                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-5">

                        <i class="fa-solid fa-clock-rotate-left
                              fa-3x text-muted mb-3"></i>

                        <h5 class="fw-bold">
                            ပို့ဆောင်မှုမှတ်တမ်း မရှိသေးပါ
                        </h5>

                        <p class="text-muted mb-0">
                            ပြီးဆုံးခဲ့သော delivery များ ဒီနေရာမှာ ပေါ်လာပါမယ်။
                        </p>

                    </div>
                @endforelse

            </div>

        </div>

    </div>
@endsection
