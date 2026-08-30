@extends('buyer.layout.main')

@section('content')

<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h4 class="fw-bold mb-1">

                <i class="fa-solid fa-truck text-primary me-2"></i>

                Shipment Detail

            </h4>

            <p class="text-muted mb-0">

                SH-{{
                    str_pad(
                        $shipment->shipment_id,
                        5,
                        '0',
                        STR_PAD_LEFT
                    )
                }}

            </p>

        </div>


        <a
            href="{{ route('shipments.list') }}"
            class="btn btn-outline-secondary">

            <i class="fa-solid fa-arrow-left me-1"></i>

            နောက်သို့

        </a>

    </div>


    {{-- Alert --}}
    @if(session('success'))

        <div class="alert alert-success">

            <i class="fa-solid fa-circle-check me-2"></i>

            {{ session('success') }}

        </div>

    @endif


    @if(session('error'))

        <div class="alert alert-danger">

            <i class="fa-solid fa-circle-exclamation me-2"></i>

            {{ session('error') }}

        </div>

    @endif


    <div class="row g-4">


        {{-- Left --}}
        <div class="col-lg-8">


            {{-- Shipment Information --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white">

                    <h6 class="fw-bold mb-0">

                        <i class="fa-solid fa-box me-2 text-primary"></i>

                        Shipment အချက်အလက်

                    </h6>

                </div>


                <div class="card-body">

                    <div class="row g-3">


                        <div class="col-md-6">

                            <label class="text-muted small">
                                Shipment ID
                            </label>

                            <div class="fw-semibold">

                                SH-{{
                                    str_pad(
                                        $shipment->shipment_id,
                                        5,
                                        '0',
                                        STR_PAD_LEFT
                                    )
                                }}

                            </div>

                        </div>


                        <div class="col-md-6">

                            <label class="text-muted small">
                                Buyer Order
                            </label>

                            <div class="fw-semibold">

                                #{{ $shipment->buyer_order_id }}

                            </div>

                        </div>


                        <div class="col-md-6">

                            <label class="text-muted small">
                                သီးနှံ
                            </label>

                            <div class="fw-semibold">

                                {{ $shipment->crop_name ?? '-' }}

                            </div>

                        </div>


                        <div class="col-md-6">

                            <label class="text-muted small">
                                ပို့ဆောင်မည့်ပမာဏ
                            </label>

                            <div class="fw-semibold">

                                {{ enToMmNumber(number_format(
                                    $shipment->quantity_shipped ?? 0,
                                    0)
                                ) }}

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

                            <label class="text-muted small">
                                အကွာအဝေး
                            </label>

                            <div class="fw-semibold">

                                {{ enToMmNumber(number_format(
                                    $shipment->distance_km ?? 0,
                                    0)
                                ) }}

                                ကီလိုမီတာ

                            </div>

                        </div>


                        <div class="col-md-6">

                            <label class="text-muted small">
                                Delivery Fee
                            </label>

                            <div class="fw-semibold">

                                {{ enToMmNumber(number_format(
                                    $shipment->delivery_fee ?? 0,
                                    0)
                                ) }}

                                ကျပ်

                            </div>

                        </div>


                    </div>

                </div>

            </div>


            {{-- Shipment Items --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white">

                    <h6 class="fw-bold mb-0">

                        <i class="fa-solid fa-boxes-stacked me-2 text-primary"></i>

                        Shipment Items

                    </h6>

                </div>


                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table align-middle">

                            <thead>

                                <tr>

                                    <th>#</th>

                                    <th>Batch Code</th>

                                    <th>Warehouse</th>

                                    <th>Quantity</th>

                                    <th>Unit</th>

                                </tr>

                            </thead>


                            <tbody>

                                @forelse($shipmentItems as $index => $item)

                                    <tr>

                                        <td>
                                            {{ $index + 1 }}
                                        </td>

                                        <td>

                                            <strong>
                                                {{ $item->batch_code }}
                                            </strong>

                                        </td>

                                        <td>
                                            {{ $item->warehouse_name }}
                                        </td>

                                        <td>
                                            {{ enToMmNumber(number_format(
                                                $item->quantity,
                                                0)
                                            ) }}
                                        </td>

                                        <td>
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
                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td
                                            colspan="5"
                                            class="text-center text-muted py-4">

                                            Shipment Item မရှိပါ။

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>


            {{-- Delivery Location --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h6 class="fw-bold mb-0">

                        <i class="fa-solid fa-location-dot me-2 text-danger"></i>

                        Delivery Location

                    </h6>

                </div>


                <div class="card-body">

                    <p class="mb-2">

                        <strong>လိပ်စာ</strong>

                    </p>

                    <p class="text-muted">

                        {{ $shipment->address }}

                    </p>


                    <div class="row">

                        <div class="col-md-6">

                            <strong>
                                မြို့နယ်
                            </strong>

                            <p class="text-muted">
                                {{ $shipment->township }}
                            </p>

                        </div>


                        <div class="col-md-6">

                            <strong>
                                တိုင်းဒေသကြီး / ပြည်နယ်
                            </strong>

                            <p class="text-muted">
                                {{ $shipment->state_region }}
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Right --}}
        <div class="col-lg-4">


            {{-- Status Card --}}
            <div class="card border-0 shadow-sm mb-4">

                <div class="card-header bg-white">

                    <h6 class="fw-bold mb-0">

                        <i class="fa-solid fa-clock me-2 text-primary"></i>

                        Shipment Status

                    </h6>

                </div>


                <div class="card-body text-center">


                    @if($shipment->shipment_status === 'pending')

                        <span class="badge bg-secondary fs-6 px-3 py-2">
                            စောင့်ဆိုင်းနေသည်
                        </span>

                        <p class="text-muted small mt-3 mb-0">
                            Shipment ကို ပြင်ဆင်နေပါသည်။
                        </p>


                    @elseif($shipment->shipment_status === 'shipped')

                        <span class="badge bg-primary fs-6 px-3 py-2">
                            ပို့ဆောင်ရန် အသင့်ဖြစ်သည်
                        </span>

                        <p class="text-muted small mt-3 mb-0">
                            Shipment ပို့ဆောင်ရန် အသင့်ဖြစ်သည်
                        </p>


                    @elseif($shipment->shipment_status === 'inTransit')

                        <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                            ပို့ဆောင်နေသည်
                        </span>

                        <p class="text-muted small mt-3">
                            သင့်ထံသို့ ပို့ဆောင်နေပါသည်။
                        </p>


                        {{-- Confirm Delivery --}}
                        <form
                            action="{{ route(
                                'shipments.confirmDelivery',
                                $shipment->order_shipment_id
                            ) }}"
                            method="POST"
                            onsubmit="return confirm(
                                'ပစ္စည်းကို လက်ခံရရှိပြီးကြောင်း အတည်ပြုမှာ သေချာပါသလား?'
                            )">

                            @csrf

                            <button
                                type="submit"
                                class="btn btn-success w-100">

                                <i class="fa-solid fa-circle-check me-2"></i>

                                ပစ္စည်းလက်ခံရရှိပြီ

                            </button>

                        </form>


                    @elseif($shipment->shipment_status === 'delivered')

                        <span class="badge bg-success fs-6 px-3 py-2">

                            <i class="fa-solid fa-check me-1"></i>

                            ပစ္စည်းရောက်ရှိပြီး

                        </span>

                        <div class="alert alert-success mt-3 mb-0">

                            <i class="fa-solid fa-circle-check me-1"></i>

                            ပစ္စည်းလက်ခံရရှိပြီးပါပြီ။

                        </div>


                    @elseif($shipment->shipment_status === 'cancelled')

                        <span class="badge bg-danger fs-6 px-3 py-2">
                            ပယ်ဖျက်ပြီး
                        </span>

                        <p class="text-muted small mt-3 mb-0">
                            Shipment ကို ပယ်ဖျက်ထားပါသည်။
                        </p>

                    @endif

                </div>

            </div>


            {{-- Driver Card --}}
            <div class="card border-0 shadow-sm">

                <div class="card-header bg-white">

                    <h6 class="fw-bold mb-0">

                        <i class="fa-solid fa-user-tie me-2 text-primary"></i>

                        ယာဉ်မောင်းအချက်အလက်

                    </h6>

                </div>


                <div class="card-body">

                    @if($shipment->driver_name)

                        <div class="mb-3">

                            <small class="text-muted">
                                ယာဉ်မောင်းအမည်
                            </small>

                            <div class="fw-semibold">
                                {{ $shipment->driver_name }}
                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                ဖုန်း
                            </small>

                            <div class="fw-semibold">
                                {{ $shipment->driver_phone }}
                            </div>

                        </div>


                        <div class="mb-3">

                            <small class="text-muted">
                                ယာဉ်အမျိုးအစား
                            </small>

                            <div class="fw-semibold">

                                {{ $shipment->vehicle_type ?? '-' }}

                            </div>

                        </div>


                        <div>

                            <small class="text-muted">
                                ယာဉ်
                            </small>

                            <div class="fw-semibold">

                                {{ $shipment->vehicle_brand ?? '' }}

                                {{ $shipment->vehicle_model ?? '' }}

                            </div>

                        </div>

                    @else

                        <div class="text-center text-muted">

                            <i class="fa-solid fa-user-slash fa-2x mb-2"></i>

                            <p class="mb-0">
                                ယာဉ်မောင်း မသတ်မှတ်ရသေးပါ။
                            </p>

                        </div>

                    @endif

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
