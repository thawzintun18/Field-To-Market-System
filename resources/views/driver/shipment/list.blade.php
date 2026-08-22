@extends('driver.layouts.main')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="mb-4">

            <h4 class="fw-bold mb-1">

                <i class="fa-solid fa-truck text-primary me-2"></i>

                My Shipments

            </h4>

            <p class="text-muted mb-0">
                သင့်ထံ Assign လုပ်ထားသော Shipment များ
            </p>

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


        {{-- Status Filter --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <form method="GET" action="{{ route('driver#shipment#list') }}">

                    <div class="row g-3">

                        <div class="col-md-4">

                            <label class="form-label fw-semibold">
                                ပို့ဆောင်မှုအခြေအနေ
                            </label>

                            <select name="status" class="form-select">

                                <option value="">
                                    အားလုံး
                                </option>

                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                                    စောင့်ဆိုင်းနေသည်
                                </option>

                                <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>
                                    ပစ္စည်းတင်ပြီး
                                </option>

                                <option value="inTransit" {{ request('status') == 'inTransit' ? 'selected' : '' }}>
                                    ပို့ဆောင်နေဆဲ
                                </option>

                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>
                                    ပို့ဆောင်ပြီး
                                </option>

                            </select>

                        </div>


                        <div class="col-md-3 d-flex align-items-end">

                            <button type="submit" class="btn btn-primary w-100">

                                <i class="fa-solid fa-filter me-1"></i>

                                စစ်ထုတ်ရန်

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- Shipment Table --}}
        <div class="card border-0 shadow-sm">

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">

                            <tr>

                                <th class="px-3">
                                    #
                                </th>

                                <th>
                                    သီးနှံ
                                </th>

                                <th>
                                    ပမာဏ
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
                                    Status
                                </th>

                                <th>
                                    Action
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @forelse($shipments as $shipment)
                                <tr>

                                    <td class="px-3">
                                        {{ $shipment->id }}
                                    </td>


                                    <td>
                                        {{ $shipment->crop_name ?? '-' }}
                                    </td>


                                    <td>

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

                                    </td>


                                    <td>

                                        <i class="fa-solid fa-location-dot text-danger me-1"></i>

                                        {{ $shipment->address }} /
                                        {{ $shipment->township }} /
                                        {{ $shipment->state_region }}

                                    </td>


                                    <td>

                                        {{ enToMmNumber(number_format($shipment->distance_km)) }}

                                        ကီလိုမီတာ

                                    </td>


                                    <td>

                                        {{ enToMmNumber(number_format($shipment->delivery_fee)) }}

                                        ကျပ်

                                    </td>


                                    <td>

                                        @include('driver.shipment.status-badge', [
                                            'status' => $shipment->status,
                                        ])

                                    </td>


                                    <td>

                                        <a href="{{ route('driver#shipment#detail', $shipment->id) }}"
                                            class="btn btn-sm btn-primary">

                                            <i class="fa-solid fa-eye me-1"></i>

                                            အသေးစိတ်

                                        </a>

                                    </td>

                                </tr>

                            @empty

                                <tr>

                                    <td colspan="8" class="text-center py-5 text-muted">

                                        Shipment မရှိသေးပါ။

                                    </td>

                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>


            <div class="card-footer bg-white">

                {{ $shipments->links() }}

            </div>

        </div>

    </div>
@endsection
