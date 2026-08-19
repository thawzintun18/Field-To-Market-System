@extends('broker.layout.main')

@section('content')
    <div class="container">

        {{-- ===================================== --}}
        {{-- HEADER --}}
        {{-- ===================================== --}}

        <div class="d-flex justify-content-between align-items-center my-4">

            <div>
                <h3 class="fw-bold mb-1">
                    ယာဉ်မောင်းသူရွေးချယ်ခြင်း
                </h3>

                <p class="text-muted mb-0">
                    ပို့ဆောင်ရန် ယာဉ်မောင်းသူတစ်ဦး ရွေးချယ်ပါ
                </p>
            </div>

            <a href="{{ url()->previous() }}" class="btn btn-light border">

                <i class="fa-solid fa-arrow-left me-1"></i>
                ပြန်သွားမည်

            </a>

        </div>


        {{-- ===================================== --}}
        {{-- BUYER ORDER INFORMATION --}}
        {{-- ===================================== --}}

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-header bg-white py-3">

                <h5 class="fw-bold mb-0">

                    <i class="fa-solid fa-file-invoice me-2"></i>

                    ပို့ဆောင်မည့် Order အချက်အလက်

                </h5>

            </div>


            <div class="card-body">

                <div class="row">


                    {{-- Order ID --}}
                    <div class="col-md-3 mb-3">

                        <small class="text-muted">
                            Order ID
                        </small>

                        <div class="fw-bold">
                            #{{ $buyerOrder->id }}
                        </div>

                    </div>


                    {{-- Crop --}}
                    <div class="col-md-3 mb-3">

                        <small class="text-muted">
                            သီးနှံ
                        </small>

                        <div class="fw-semibold">
                            {{ $buyerOrder->crop_name }}
                        </div>

                    </div>


                    {{-- Quantity --}}
                    <div class="col-md-3 mb-3">

                        <small class="text-muted">
                            လိုအပ်သောပမာဏ
                        </small>

                        <div class="fw-semibold">

                            {{ $buyerOrder->quantity_required }}
                            {{ $buyerOrder->unit }}

                        </div>

                    </div>


                    {{-- Delivery City --}}
                    <div class="col-md-3 mb-3">

                        <small class="text-muted">
                            ပို့ဆောင်မည့်မြို့
                        </small>

                        <div class="fw-semibold">
                            {{ $buyerOrder->state_region }}
                        </div>

                    </div>


                    {{-- Delivery Location --}}
                    <div class="col-md-6">

                        <small class="text-muted">
                            ပို့ဆောင်မည့်နေရာ
                        </small>

                        <div class="fw-semibold">

                            {{ $buyerOrder->address }}/{{ $buyerOrder->township }}

                        </div>

                    </div>


                    {{-- Needed Date --}}
                    <div class="col-md-3">

                        <small class="text-muted">
                            လိုအပ်သည့်ရက်
                        </small>

                        <div class="fw-semibold">

                            {{ $buyerOrder->needed_by_date }}

                        </div>

                    </div>


                    {{-- Status --}}
                    <div class="col-md-3">

                        <small class="text-muted">
                            Status
                        </small>

                        <div>

                            @if ($buyerOrder->status == 'pending')
                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>
                            @elseif ($buyerOrder->status == 'approved')
                                <span class="badge bg-primary">
                                    Approved
                                </span>
                            @elseif ($buyerOrder->status == 'confirmed')
                                <span class="badge bg-success">
                                    Confirmed
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    {{ ucfirst($buyerOrder->status) }}
                                </span>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ===================================== --}}
        {{-- SEARCH --}}
        {{-- ===================================== --}}

        <div class="card shadow-sm border-0 mb-4">

            <div class="card-body">

                <form
                    action="{{ route('broker#driverList', $buyerOrder->id) }}"
                    method="GET">

                    <div class="row align-items-end">


                        {{-- Search --}}
                        <div class="col-md-8">

                            <label class="form-label fw-semibold">

                                ယာဉ်မောင်းသူရှာရန်

                            </label>

                            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                                placeholder="အမည်၊ ဖုန်းနံပါတ်၊ ယာဉ်နံပါတ်ဖြင့်ရှာပါ">

                        </div>


                        {{-- Buttons --}}
                        <div class="col-md-4">

                            <button type="submit" class="btn btn-primary me-2">

                                <i class="fa-solid fa-magnifying-glass me-1"></i>

                                ရှာမည်

                            </button>


                            <a href="{{ route('broker#driverList', $buyerOrder->id) }}"
                                class="btn btn-light border">

                                Reset

                            </a>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        {{-- ===================================== --}}
        {{-- DRIVER LIST --}}
        {{-- ===================================== --}}

        @forelse ($driver as $item)
            <div class="card shadow-sm border-0 mb-3">

                <div class="card-body">

                    <div class="row align-items-center">


                        {{-- DRIVER IMAGE --}}

                        <div class="col-md-1 text-center">

                            @if ($item->vehicle_image)
                                <img src="{{ asset('DriverImages/' . $item->vehicle_image) }}" class="rounded-circle"
                                    style="width:55px;height:55px;object-fit:cover;">
                            @else
                                <div class="rounded-circle bg-light d-inline-flex
                                    align-items-center justify-content-center"
                                    style="width:55px;height:55px;">
                                    <i class="fa-solid fa-user-tie fs-4 text-primary"></i>
                                </div>
                            @endif

                        </div>


                        {{-- DRIVER INFORMATION --}}
                        <div class="col-md-7">

                            <h5 class="fw-bold mb-2">

                                {{ $item->name }}

                            </h5>


                            <div class="row">


                                {{-- Phone --}}
                                <div class="col-md-6 mb-1">

                                    <small class="text-muted">
                                        ဖုန်း
                                    </small>

                                    <div>
                                        {{ $item->phone }}
                                    </div>

                                </div>


                                {{-- License --}}
                                <div class="col-md-6 mb-1">

                                    <small class="text-muted">
                                        ယာဉ်မောင်းလိုင်စင်
                                    </small>

                                    <div>
                                        {{ $item->license_number }}
                                    </div>

                                </div>


                                {{-- Vehicle --}}
                                <div class="col-md-6 mb-1">

                                    <small class="text-muted">
                                        ယာဉ်အမျိုးအစား
                                    </small>

                                    <div>

                                        {{ $item->vehicle_type }}

                                        @if ($item->vehicle_brand)
                                            - {{ $item->vehicle_brand }}
                                        @endif

                                    </div>

                                </div>


                                {{-- Vehicle Number --}}
                                <div class="col-md-6 mb-1">

                                    <small class="text-muted">
                                        ယာဉ်နံပါတ်
                                    </small>

                                    <div class="fw-semibold">

                                        {{ $item->vehicle_number }}

                                    </div>

                                </div>


                                {{-- Capacity --}}
                                <div class="col-md-6 mb-1">

                                    <small class="text-muted">
                                        တင်ဆောင်နိုင်မှု
                                    </small>

                                    <div>

                                        {{ number_format($item->load_capacity, 2) }}

                                        တန်

                                    </div>

                                </div>


                                {{-- Experience --}}
                                <div class="col-md-6 mb-1">

                                    <small class="text-muted">
                                        အတွေ့အကြုံ
                                    </small>

                                    <div>

                                        {{ $item->experience_year ?? 0 }}

                                        နှစ်

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- STATUS + ACTION --}}
                        <div class="col-md-4 text-md-end mt-3 mt-md-0">


                            {{-- Status --}}
                            <div class="mb-3">

                                <span class="badge bg-success">

                                    Available

                                </span>

                            </div>


                            {{-- Select Driver --}}
                            <a href="{{ route('broker#shipment#create', [
                                'buyerOrderId' => $buyerOrder->id,
                                'driver_id' => $item->id,
                            ]) }}"
                                class="btn btn-primary">

                                <i class="fa-solid fa-truck me-1"></i>

                                ဒီ Driver ရွေးမည်

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        @empty

            {{-- ================================= --}}
            {{-- NO DRIVER --}}
            {{-- ================================= --}}

            <div class="card border-0 shadow-sm">

                <div class="card-body text-center py-5">

                    <i class="fa-solid fa-truck fs-1 text-muted mb-3"></i>

                    <h5 class="fw-bold">
                        ယာဉ်မောင်းသူ မတွေ့ပါ
                    </h5>

                    <p class="text-muted mb-0">

                        လက်ရှိအချိန်တွင် ရွေးချယ်နိုင်သော
                        ယာဉ်မောင်းသူမရှိပါ။

                    </p>

                </div>

            </div>
        @endforelse
        {{-- ===================================== --}}
        {{-- PAGINATION --}}
        {{-- ===================================== --}}

        @if ($driver->hasPages())
            <div class="d-flex justify-content-center mt-4">

                {{ $driver->links() }}

            </div>
        @endif
    </div>
@endsection
