@extends('broker.layout.main')

@section('content')

    <div class="container">

        {{-- Page Header --}}
        <div class="d-flex justify-content-between align-items-center my-4">

            <div>
                <h3 class="fw-bold mb-1">
                    ယာဉ်မောင်းသူရွေးချယ်ခြင်း
                </h3>

                <p class="text-muted mb-0">
                    ကုန်ပို့ဆောင်ရန်အတွက် ယာဉ်မောင်းသူကို ရွေးချယ်ပါ
                </p>
            </div>

            <a href="{{ url()->previous() }}"
                class="btn btn-secondary">
                ← ပြန်သွားမည်
            </a>

        </div>


        {{-- Search --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <form action="{{ route('shipment#driverList') }}" method="GET"> {{--  --}}

                    <div class="row align-items-end">

                        <div class="col-md-8">

                            <label class="form-label fw-semibold">
                                ယာဉ်မောင်းသူရှာရန်
                            </label>

                            <input type="text"
                                name="search"
                                value="{{ request('search') }}"
                                class="form-control"
                                placeholder="အမည်၊ ဖုန်းနံပါတ်၊ ယာဉ်နံပါတ်ဖြင့်ရှာပါ">

                        </div>

                        <div class="col-md-4">

                            <button type="submit"
                                class="btn btn-primary me-2">

                                <i class="fa-solid fa-magnifying-glass me-1"></i>
                                ရှာမည်

                            </button>

                            <a href="{{ route('shipment#driverList') }}" {{--  --}}
                                class="btn btn-light border me-2">

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- Driver List --}}
        <div class="row">

            @forelse ($driver as $item)

                <div class="col-xl-4 col-lg-6 col-md-6 mb-4">

                    <div class="card h-100 border-0 shadow-sm">

                        {{-- Driver Image --}}
                        <div class="text-center pt-4">

                            @if (!empty($item->vehicle_image))
                                <img src="{{ asset('DriverImages/' . $item->vehicle_image) }}"
                                    class="rounded-circle"
                                    width="100"
                                    height="100"
                                    style="object-fit: cover;"
                                    alt="Driver">
                            @else
                                <div class="rounded-circle bg-light d-inline-flex
                                    align-items-center justify-content-center"
                                    style="width:100px;height:100px;">

                                    <i class="fa-solid fa-user fa-3x text-secondary"></i>

                                </div>
                            @endif

                        </div>


                        {{-- Driver Information --}}
                        <div class="card-body text-center">

                            <h5 class="fw-bold mb-1">
                                {{ $item->name }}
                            </h5>

                            <p class="text-muted mb-3">
                                {{ $item->phone }}
                            </p>


                            <div class="text-start">

                                <div class="d-flex justify-content-between mb-2">

                                    <span class="text-muted">
                                        ယာဉ်အမျိုးအစား
                                    </span>

                                    <span class="fw-semibold">
                                        {{ $item->vehicle_type }}
                                    </span>

                                </div>


                                <div class="d-flex justify-content-between mb-2">

                                    <span class="text-muted">
                                        ယာဉ်နံပါတ်
                                    </span>

                                    <span class="fw-semibold">
                                        {{ $item->vehicle_number }}
                                    </span>

                                </div>


                                <div class="d-flex justify-content-between mb-2">

                                    <span class="text-muted">
                                        တင်ဆောင်နိုင်မှု
                                    </span>

                                    <span class="fw-semibold">
                                        {{ number_format($item->load_capacity) }} kg
                                    </span>

                                </div>


                                <div class="d-flex justify-content-between">

                                    <span class="text-muted">
                                        အခြေအနေ
                                    </span>

                                    @if ($item->status == 'approved')

                                        <span class="badge bg-success">
                                            Available
                                        </span>

                                    @elseif ($item->status == 'pending')

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            {{ ucfirst($item->status) }}
                                        </span>

                                    @endif

                                </div>

                            </div>

                        </div>


                        {{-- Action --}}
                        <div class="card-footer bg-white border-0 p-3">

                            @if ($item->status == 'approved')

                                 <a href="{{ route('broker#shipment#create', $item->id) }}"
                                    class="btn btn-primary w-100">

                                    <i class="fa-solid fa-truck me-2"></i>

                                    ဒီ Driver ကိုရွေးမည်

                                </a>

                            @else

                                <button type="button"
                                    class="btn btn-secondary w-100"
                                    disabled>

                                    Driver အသုံးပြု၍မရပါ

                                </button>

                            @endif

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="card border-0 shadow-sm">

                        <div class="card-body text-center py-5">

                            <i class="fa-solid fa-truck fa-3x text-muted mb-3"></i>

                            <h5 class="fw-bold">
                                Driver မတွေ့ပါ
                            </h5>

                            <p class="text-muted mb-0">
                                လက်ရှိတွင် အသုံးပြုနိုင်သော Driver မရှိသေးပါ။
                            </p>

                        </div>

                    </div>

                </div>

            @endforelse

        </div>


        {{-- Pagination --}}
        @if ($driver instanceof \Illuminate\Pagination\LengthAwarePaginator)

            <div class="d-flex justify-content-center mt-3">

                {{ $driver->links() }}

            </div>

        @endif

    </div>

@endsection
