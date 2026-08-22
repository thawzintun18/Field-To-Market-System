@extends('driver.layouts.main')


@section('content')
    <div class="container-fluid py-4">

        {{-- Page Header --}}
        <div class="mb-4">

            <h4 class="fw-bold mb-1">

                <i class="fa-solid fa-gauge-high text-primary me-2"></i>

                Driver Dashboard

            </h4>

            <p class="text-muted mb-0">
                သင်၏ Driver Account နှင့် ပို့ဆောင်ရေးအခြေအနေ
            </p>

        </div>


        {{-- Flash Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                <i class="fa-solid fa-circle-check me-2"></i>

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">

                <i class="fa-solid fa-circle-exclamation me-2"></i>

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Driver Status Card --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <div class="row align-items-center">

                    {{-- Status Information --}}
                    <div class="col-md-7">

                        <div class="d-flex align-items-center">

                            <div class="status-icon me-3">

                                @if ($driver->status === 'approved' && $driver->is_online)
                                    <i class="fa-solid fa-circle text-success fs-1"></i>
                                @elseif($driver->status === 'approved')
                                    <i class="fa-solid fa-circle text-secondary fs-1"></i>
                                @elseif($driver->status === 'pending')
                                    <i class="fa-solid fa-clock text-warning fs-1"></i>
                                @elseif($driver->status === 'rejected')
                                    <i class="fa-solid fa-circle-xmark text-danger fs-1"></i>
                                @elseif($driver->status === 'suspended')
                                    <i class="fa-solid fa-ban text-danger fs-1"></i>
                                @endif

                            </div>


                            <div>

                                <h5 class="fw-bold mb-1">

                                    @if ($driver->status === 'approved')
                                        @if ($driver->is_online)
                                            Online
                                        @else
                                            Offline
                                        @endif
                                    @elseif($driver->status === 'pending')
                                        စစ်ဆေးနေပါသည်
                                    @elseif($driver->status === 'rejected')
                                        ငြင်းပယ်ထားပါသည်
                                    @elseif($driver->status === 'suspended')
                                        ယာယီပိတ်ထားပါသည်
                                    @endif

                                </h5>


                                <p class="text-muted mb-0">

                                    @if ($driver->status === 'approved')
                                        @if ($driver->is_online)
                                            လက်ရှိတွင် ပို့ဆောင်ရေးအတွက် အသင့်ဖြစ်နေပါသည်။
                                        @else
                                            ပို့ဆောင်ရေး လက်ခံရန် Online ပြောင်းနိုင်ပါသည်။
                                        @endif
                                    @elseif($driver->status === 'pending')
                                        သင်၏ Driver Account ကို Admin မှ စစ်ဆေးနေပါသည်။
                                    @elseif($driver->status === 'rejected')
                                        သင်၏ Driver Registration ကို ငြင်းပယ်ထားပါသည်။
                                    @elseif($driver->status === 'suspended')
                                        သင်၏ Driver Account ကို ယာယီပိတ်ထားပါသည်။
                                    @endif

                                </p>

                            </div>

                        </div>

                    </div>


                    {{-- Online / Offline Button --}}
                    <div class="col-md-5 mt-3 mt-md-0">

                        @if ($driver->status === 'approved')
                            @if ($driver->is_online)
                                {{-- Go Offline --}}
                                <form method="POST" action="{{ route('driver#offline') }}">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-outline-secondary w-100 py-2"
                                        onclick="return confirm('Offline ပြောင်းမလား?')">

                                        <i class="fa-solid fa-power-off me-2"></i>

                                        Offline ပြောင်းရန်

                                    </button>

                                </form>
                            @else
                                {{-- Go Online --}}
                                <form method="POST" action="{{ route('driver#online') }}">

                                    @csrf
                                    @method('PATCH')

                                    <button type="submit" class="btn btn-success w-100 py-2"
                                        onclick="return confirm('Online ပြောင်းပြီး ပို့ဆောင်ရေး လက်ခံမလား?')">

                                        <i class="fa-solid fa-toggle-on me-2"></i>

                                        Online ပြောင်းရန်

                                    </button>

                                </form>
                            @endif
                        @else
                            <button type="button" class="btn btn-secondary w-100 py-2" disabled>

                                <i class="fa-solid fa-lock me-2"></i>

                                Online ပြောင်း၍မရပါ

                            </button>
                        @endif

                    </div>

                </div>

            </div>

        </div>


        <div class="row g-3 mb-4">

            {{-- စောင့်ဆိုင်းနေသော Shipment --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <small class="text-muted">
                                    စောင့်ဆိုင်းနေသည်
                                </small>

                                <h3 class="fw-bold mb-0">
                                    {{ enToMmNumber(number_format($pendingCount)) }}
                                </h3>

                            </div>

                            <div class="text-warning fs-3">

                                <i class="fa-solid fa-clock"></i>

                            </div>

                        </div>

                        <small class="text-muted">
                            စောင့်ဆိုင်းနေသော ပို့ဆောင်မှု
                        </small>

                    </div>

                </div>

            </div>


            {{-- ပစ္စည်းတင်ပြီး --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <small class="text-muted">
                                    ပစ္စည်းတင်ပြီး
                                </small>

                                <h3 class="fw-bold mb-0">
                                    {{ enToMmNumber(number_format($shippedCount)) }}
                                </h3>

                            </div>

                            <div class="text-primary fs-3">

                                <i class="fa-solid fa-box"></i>

                            </div>

                        </div>

                        <small class="text-muted">
                            ပစ္စည်းတင်ဆောင်ပြီးသော ပို့ဆောင်မှု
                        </small>

                    </div>

                </div>

            </div>


            {{-- ပို့ဆောင်နေဆဲ --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <small class="text-muted">
                                    ပို့ဆောင်နေဆဲ
                                </small>

                                <h3 class="fw-bold mb-0">
                                    {{ enToMmNumber(number_format($inTransitCount)) }}
                                </h3>

                            </div>

                            <div class="text-info fs-3">

                                <i class="fa-solid fa-truck-fast"></i>

                            </div>

                        </div>

                        <small class="text-muted">
                            လမ်းခရီးတွင် ပို့ဆောင်နေဆဲ
                        </small>

                    </div>

                </div>

            </div>


            {{-- အောင်မြင်စွာ ပို့ဆောင်ပြီး --}}
            <div class="col-xl-3 col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-body">

                        <div class="d-flex justify-content-between">

                            <div>

                                <small class="text-muted">
                                    ပို့ဆောင်ပြီး
                                </small>

                                <h3 class="fw-bold mb-0">
                                    {{ enToMmNumber(number_format($deliveredCount)) }}
                                </h3>

                            </div>

                            <div class="text-success fs-3">

                                <i class="fa-solid fa-circle-check"></i>

                            </div>

                        </div>

                        <small class="text-muted">
                            အောင်မြင်စွာ ပို့ဆောင်ပြီးသော ပို့ဆောင်မှု
                        </small>

                    </div>

                </div>

            </div>

        </div>



        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 py-3">

                <div class="d-flex justify-content-between align-items-center">

                    <div>

                        <h5 class="fw-bold mb-1">
                            Assigned Shipments
                        </h5>

                        <small class="text-muted">
                            သင့်ထံ Assign လုပ်ထားသော Shipment များ
                        </small>

                    </div>

                    <a href="{{ route('driver#shipment#list') }}" class="btn btn-sm btn-outline-primary">

                        အားလုံးကြည့်ရန်

                        <i class="fa-solid fa-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>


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

                                        {{ $shipment->quantity_shipped }}

                                        {{-- {{ $shipment->unit }} --}}

                                    </td>


                                    <td>

                                        <i class="fa-solid fa-location-dot text-danger me-1"></i>

                                        {{ $shipment->address }} / {{ $shipment->township }} /
                                        {{ $shipment->state_region }}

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

                                    <td colspan="6" class="text-center py-5 text-muted">

                                        <i class="fa-solid fa-box-open fs-2 mb-2"></i>

                                        <div>
                                            လက်ရှိ Shipment မရှိသေးပါ။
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
