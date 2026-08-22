@extends('buyer.layout.main')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="mb-4">

            <h4 class="fw-bold mb-1">
                <i class="fa-solid fa-truck-fast text-primary me-2"></i>
                Shipment များ
            </h4>

            <p class="text-muted mb-0">
                သင်၏ Order များအတွက် ပို့ဆောင်နေသော Shipment များ
            </p>

        </div>


        {{-- Success --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                <i class="fa-solid fa-circle-check me-2"></i>

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Error --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                <i class="fa-solid fa-circle-exclamation me-2"></i>

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        <div class="card border-0 shadow-sm">

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table align-middle">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Shipment</th>

                                <th>သီးနှံ</th>

                                <th>ပမာဏ</th>

                                <th>ယာဉ်မောင်း</th>

                                <th>ပို့ဆောင်မည့်နေရာ</th>

                                <th>Status</th>

                                <th>လုပ်ဆောင်ချက်</th>

                            </tr>

                        </thead>

                        <tbody>

                            @forelse($shipments as $index => $shipment)
                                <tr>

                                    <td>
                                        {{ $index + 1 }}
                                    </td>


                                    <td>

                                        <strong>
                                            SH-{{ str_pad($shipment->shipment_id, 5, '0', STR_PAD_LEFT) }}
                                        </strong>

                                        <br>

                                        <small class="text-muted">
                                            Order #{{ $shipment->buyer_order_id }}
                                        </small>

                                    </td>


                                    <td>

                                        {{ $shipment->crop_name ?? '-' }}

                                    </td>


                                    <td>

                                        <strong>
                                            {{ enToMmNumber(number_format($shipment->quantity_allocated, 0)) }}
                                        </strong>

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

                                    </td>


                                    <td>

                                        @if ($shipment->driver_name)
                                            <strong>
                                                {{ $shipment->driver_name }}
                                            </strong>

                                            <br>

                                            <small class="text-muted">
                                                {{ $shipment->driver_phone }}
                                            </small>
                                        @else
                                            <span class="text-muted">
                                                ယာဉ်မောင်း မသတ်မှတ်ရသေးပါ
                                            </span>
                                        @endif

                                    </td>


                                    <td>

                                        {{ $shipment->township }}

                                        <br>

                                        <small class="text-muted">
                                            {{ $shipment->state_region }}
                                        </small>

                                    </td>


                                    {{-- Status --}}
                                    <td>

                                        @if ($shipment->shipment_status === 'pending')
                                            <span class="badge bg-secondary">
                                                စောင့်ဆိုင်းနေသည်
                                            </span>
                                        @elseif($shipment->shipment_status === 'shipped')
                                            <span class="badge bg-primary">
                                                ပို့ဆောင်ရန် အသင့်ဖြစ်သည်
                                            </span>
                                        @elseif($shipment->shipment_status === 'inTransit')
                                            <span class="badge bg-warning text-dark">
                                                ပို့ဆောင်နေသည်
                                            </span>
                                        @elseif($shipment->shipment_status === 'delivered')
                                            <span class="badge bg-success">
                                                ပစ္စည်းရောက်ရှိပြီး
                                            </span>
                                        @elseif($shipment->shipment_status === 'cancelled')
                                            <span class="badge bg-danger">
                                                ပယ်ဖျက်ပြီး
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                အခြေနေမသိရှိရသေး
                                            </span>
                                        @endif

                                    </td>


                                    {{-- Action --}}
                                    <td>

                                        <a href="{{ route('shipments.detail', $shipment->order_shipment_id) }}"
                                            class="btn btn-sm btn-outline-primary">

                                            <i class="fa-solid fa-eye me-1"></i>

                                            အသေးစိတ်

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8" class="text-center py-5 text-muted">

                                        <i class="fa-solid fa-truck-ramp-box fa-2x mb-3">
                                        </i>

                                        <div>
                                            Shipment မရှိသေးပါ။
                                        </div>

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
@endsection
