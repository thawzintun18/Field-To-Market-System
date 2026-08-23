@extends('driver.layouts.main')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h4 class="fw-bold mb-1">

                    <i class="fa-solid fa-truck-fast text-primary me-2"></i>

                    Shipment #{{ $shipment->id }}

                </h4>

                <p class="text-muted mb-0">
                    Shipment အသေးစိတ်
                </p>

            </div>


            <a href="{{ route('driver#shipment#list') }}" class="btn btn-outline-secondary">

                <i class="fa-solid fa-arrow-left me-1"></i>

                ပြန်သွားရန်

            </a>

        </div>


        {{-- Alert --}}
        @if (session('success'))
            <div class="alert alert-success">

                <i class="fa-solid fa-circle-check me-2"></i>

                {{ session('success') }}

            </div>
        @endif


        @if (session('error'))
            <div class="alert alert-danger">

                <i class="fa-solid fa-circle-exclamation me-2"></i>

                {{ session('error') }}

            </div>
        @endif


        <div class="row g-4">

            {{-- Shipment Information --}}
            <div class="col-lg-8">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">

                        <h5 class="fw-bold mb-0">
                            Shipment Information
                        </h5>

                    </div>


                    <div class="card-body">

                        <div class="row g-4">

                            <div class="col-md-6">

                                <small class="text-muted">
                                    သီးနှံ
                                </small>

                                <div class="fw-semibold">
                                    {{ $shipment->crop_name ?? '-' }}
                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    ပမာဏ
                                </small>

                                <div class="fw-semibold">

                                    {{ enToMmNumber(number_format($shipment->quantity_shipped, 0)) }}

                                    {{-- {{ $shipment->unit }} --}}
                                    @if ($shipment->unit == 'basket')
                                        တင်း
                                    @elseif ($shipment->unit == 'viss')
                                        ပိဿာ
                                    @elseif ($shipment->unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($shipment->unit == 'ton')
                                        တန်
                                    @endif

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    From
                                </small>

                                <div class="fw-semibold">

                                    <i class="fa-solid fa-location-dot text-primary me-1"></i>

                                    {{ $shipment->from_location }}

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    To
                                </small>

                                <div class="fw-semibold">

                                    <i class="fa-solid fa-location-dot text-danger me-1"></i>

                                    {{ $shipment->to_location }}

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Distance
                                </small>

                                <div class="fw-semibold">

                                    {{ enToMmNumber(number_format($shipment->distance_km)) }}

                                    ကီလိုမီတာ

                                </div>

                            </div>


                            <div class="col-md-6">

                                <small class="text-muted">
                                    Delivery Fee
                                </small>

                                <div class="fw-semibold">

                                    {{ enToMmNumber(number_format($shipment->delivery_fee)) }}

                                    ကျပ်

                                </div>

                            </div>


                            <div class="col-12">

                                <small class="text-muted">
                                    Delivery Location
                                </small>

                                <div class="fw-semibold">

                                    {{ $shipment->address }}

                                </div>

                            </div>


                            <div class="col-12">

                                <small class="text-muted">
                                    Quality Requirement
                                </small>

                                <div>

                                    {{ $shipment->quality_requirement ?? '-' }}

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Status --}}
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white py-3">

                        <h5 class="fw-bold mb-0">
                            ပို့ဆောင်မှုအချက်အလက်
                        </h5>

                    </div>


                    <div class="card-body">

                        {{-- Status Badge --}}
                        <div class="text-center mb-4">

                            @include('driver.shipment.status-badge', ['status' => $shipment->status])

                        </div>


                        {{-- =========================================================
                            Pending
                        ========================================================== --}}
                        @if ($shipment->status === 'pending')
                            <div class="d-grid gap-2">

                                {{-- Accept Shipment --}}
                                <form method="POST"
                                    action="{{ route('driver#shipment#status', $shipment->id) }}">

                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="shipped">

                                    <button type="submit" class="btn btn-primary w-100"
                                        onclick="return confirm(
                                            'ဤ Shipment ကို လက်ခံမလား?'
                                        )">

                                        <i class="fa-solid fa-box me-2"></i>

                                        Shipment လက်ခံမည်

                                    </button>

                                </form>


                                {{-- Reject Shipment --}}
                                <button type="button" class="btn btn-outline-danger w-100" data-bs-toggle="modal"
                                    data-bs-target="#rejectShipmentModal">

                                    <i class="fa-solid fa-ban me-2"></i>

                                    Shipment ငြင်းပယ်မည်

                                </button>

                            </div>


                            {{-- =========================================================
                            Shipped
                        ========================================================== --}}
                        @elseif ($shipment->status === 'shipped')
                            <form method="POST"
                                action="{{ route('driver#shipment#status', $shipment->id) }}">

                                @csrf
                                @method('PATCH')

                                <input type="hidden" name="status" value="inTransit">

                                <button type="submit" class="btn btn-info text-white w-100"
                                    onclick="return confirm(
                                        'ပို့ဆောင်မှု စတင်မလား?'
                                    )">

                                    <i class="fa-solid fa-truck-fast me-2"></i>

                                    ပို့ဆောင်မှု စတင်ရန်

                                </button>

                            </form>


                            {{-- =========================================================
                            In Transit
                        ========================================================== --}}
                        @elseif ($shipment->status === 'inTransit')
                            <div class="alert alert-info text-center mb-0">

                                <i class="fa-solid fa-truck-fast fs-3 mb-2"></i>

                                <div class="fw-bold mb-1">

                                    Shipment ပို့ဆောင်နေပါသည်။

                                </div>

                                <small class="text-muted">

                                    ပစ္စည်းရောက်ရှိပါက Buyer မှ
                                    Delivery ကို အတည်ပြုပေးရပါမည်။

                                </small>

                            </div>


                            {{-- =========================================================
                            Delivered
                        ========================================================== --}}
                        @elseif ($shipment->status === 'delivered')
                            <div class="alert alert-success text-center mb-0">

                                <i class="fa-solid fa-circle-check fs-3 mb-2"></i>

                                <div class="fw-bold">

                                    Shipment ပို့ဆောင်ပြီးပါပြီ။

                                </div>

                                <small class="text-muted">

                                    Buyer မှ ပစ္စည်းလက်ခံရရှိကြောင်း
                                    အတည်ပြုပြီးပါပြီ။

                                </small>

                            </div>


                            {{-- =========================================================
                            Rejected
                        ========================================================== --}}
                        @elseif ($shipment->status === 'rejected')
                            <div class="alert alert-danger text-center mb-0">

                                <i class="fa-solid fa-ban fs-3 mb-2"></i>

                                <div class="fw-bold mb-1">

                                    Shipment ကို ငြင်းပယ်ထားပါသည်။

                                </div>

                                @if (!empty($shipment->rejection_reason))
                                    <hr>

                                    <small>

                                        <strong>
                                            ငြင်းပယ်ရသည့်အကြောင်းရင်း
                                        </strong>

                                        <br>

                                        {{ $shipment->rejection_reason }}

                                    </small>
                                @endif

                            </div>


                            {{-- =========================================================
                            Cancelled
                        ========================================================== --}}
                        @elseif ($shipment->status === 'cancelled')
                            <div class="alert alert-dark text-center mb-0">

                                <i class="fa-solid fa-circle-xmark fs-3 mb-2"></i>

                                <div class="fw-bold">

                                    Shipment ကို ပယ်ဖျက်ထားပါသည်။

                                </div>

                            </div>
                        @endif

                    </div>

                    <div
                        class="modal fade"
                        id="rejectShipmentModal"
                        tabindex="-1"
                        aria-hidden="true">

                        <div class="modal-dialog modal-dialog-centered">

                            <div class="modal-content">

                                <div class="modal-header">

                                    <h5 class="modal-title fw-bold">

                                        <i class="fa-solid fa-ban text-danger me-2"></i>

                                        Shipment ငြင်းပယ်ရန်

                                    </h5>

                                    <button
                                        type="button"
                                        class="btn-close"
                                        data-bs-dismiss="modal">
                                    </button>

                                </div>


                                <form
                                    method="POST"
                                    action="{{ route(
                                        'driver#shipment#reject',
                                        $shipment->id
                                    ) }}">

                                    @csrf
                                    @method('PATCH')


                                    <div class="modal-body">

                                        <div class="alert alert-warning">

                                            <i class="fa-solid fa-triangle-exclamation me-1"></i>

                                            Shipment ကို Reject လုပ်ပြီးပါက
                                            အခြား Driver ထံ ပြန်လည် Assign
                                            ပြုလုပ်နိုင်ပါသည်။

                                        </div>


                                        <div class="mb-3">

                                            <label class="form-label fw-semibold">

                                                ငြင်းပယ်ရသည့်အကြောင်းရင်း

                                                <span class="text-danger">
                                                    *
                                                </span>

                                            </label>


                                            <textarea
                                                name="rejection_reason"
                                                class="form-control"
                                                rows="4"
                                                placeholder="ဘာကြောင့် Shipment ကို Reject လုပ်ရသည်ကို ရေးပေးပါ..."
                                                required></textarea>

                                        </div>

                                    </div>


                                    <div class="modal-footer">

                                        <button
                                            type="button"
                                            class="btn btn-secondary"
                                            data-bs-dismiss="modal">

                                            မလုပ်တော့ပါ

                                        </button>


                                        <button
                                            type="submit"
                                            class="btn btn-danger">

                                            <i class="fa-solid fa-ban me-1"></i>

                                            Reject လုပ်မည်

                                        </button>

                                    </div>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
