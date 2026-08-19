@extends('broker.layout.main')

@section('content')

    <div class="container">

        {{-- ========================================= --}}
        {{-- HEADER --}}
        {{-- ========================================= --}}

        <div class="d-flex justify-content-between align-items-center my-4">

            <div>
                <h3 class="fw-bold mb-1">
                    Shipment ဖန်တီးခြင်း
                </h3>

                <p class="text-muted mb-0">
                    ကုန်ပစ္စည်းပို့ဆောင်ရန် Shipment အချက်အလက်များ ဖြည့်ပါ
                </p>
            </div>

            <a href="{{ url()->previous() }}" class="btn btn-light border">

                <i class="fa-solid fa-arrow-left me-1"></i>
                ပြန်သွားမည်

            </a>

        </div>


        {{-- ========================================= --}}
        {{-- ERROR --}}
        {{-- ========================================= --}}

        @if ($errors->any())
            <div class="alert alert-danger">

                <strong>
                    အချက်အလက်များကို ပြန်လည်စစ်ဆေးပါ။
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach

                </ul>

            </div>
        @endif


        <form action="{{ route('broker#shipment#store') }}" method="POST">

            @csrf


            <div class="row">

                {{-- ================================= --}}
                {{-- LEFT SIDE --}}
                {{-- ================================= --}}

                <div class="col-lg-8">


                    {{-- ================================= --}}
                    {{-- DRIVER INFORMATION --}}
                    {{-- ================================= --}}

                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">

                            <h5 class="fw-bold mb-0">

                                <i class="fa-solid fa-id-card me-2"></i>

                                ယာဉ်မောင်းသူအချက်အလက်

                            </h5>

                        </div>


                        <div class="card-body">

                            <div class="row">




                                {{-- Name --}}
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        ယာဉ်မောင်းသူအမည်
                                    </label>

                                    <input type="text" class="form-control" value="{{ $driver->name }}" readonly>

                                </div>


                                {{-- Phone --}}
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        ဖုန်းနံပါတ်
                                    </label>

                                    <input type="text" class="form-control" value="{{ $driver->phone }}" readonly>

                                </div>


                                {{-- Vehicle --}}
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        ယာဉ်အမျိုးအစား
                                    </label>

                                    <input type="text" class="form-control" value="{{ $driver->vehicle_type }}" readonly>

                                </div>


                                {{-- Vehicle Number --}}
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        ယာဉ်နံပါတ်
                                    </label>

                                    <input type="text" class="form-control" value="{{ $driver->vehicle_number }}"
                                        readonly>

                                </div>


                                {{-- Capacity --}}
                                <div class="col-md-12">

                                    <label class="form-label">
                                        အများဆုံးတင်ဆောင်နိုင်သောပမာဏ
                                    </label>

                                    <div class="input-group">

                                        <input type="text" class="form-control"
                                            value="{{ enToMmNumber(number_format($driver->load_capacity, 0)) }}" readonly>

                                        <span class="input-group-text">
                                            kg
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ================================= --}}
                    {{-- BUYER ORDER --}}
                    {{-- ================================= --}}

                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">

                            <h5 class="fw-bold mb-0">

                                <i class="fa-solid fa-file-invoice me-2"></i>

                                Buyer Order အချက်အလက်

                            </h5>

                        </div>


                        <div class="card-body">

                            <div class="row">


                                {{-- Order ID --}}
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        Order ID
                                    </label>

                                    <input type="text" class="form-control" value="Order #{{ $buyerOrder->id }}"
                                        readonly>

                                </div>


                                {{-- Crop --}}
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        သီးနှံ
                                    </label>

                                    <input type="text" class="form-control" value="{{ $buyerOrder->crop_name }}"
                                        readonly>

                                </div>


                                {{-- Required Quantity --}}
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        လိုအပ်သောပမာဏ
                                    </label>

                                    <div class="input-group">

                                        <input type="text" class="form-control"
                                            value="{{ enToMmNumber(number_format($buyerOrder->quantity_required, 0)) }}" readonly>

                                        <span class="input-group-text">
                                            {{ $buyerOrder->unit }}
                                        </span>

                                    </div>

                                </div>


                                {{-- Delivery City --}}
                                <div class="col-md-6 mb-3">

                                    <label class="form-label">
                                        ပို့ဆောင်မည့်မြို့
                                    </label>

                                    <input type="text" class="form-control" value="{{ $buyerOrder->state_region }}"
                                        readonly>

                                </div>


                                {{-- Delivery Location --}}
                                <div class="col-md-12">

                                    <label class="form-label">
                                        ပို့ဆောင်မည့်နေရာ
                                    </label>

                                    <textarea class="form-control" rows="3" readonly>{{ $buyerOrder->address }} / {{ $buyerOrder->township }}</textarea>

                                </div>

                            </div>

                        </div>

                    </div>

                    {{-- ================================= --}}
                    {{-- STATUS --}}
                    {{-- ================================= --}}

                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-body">

                            <label class="form-label fw-semibold">
                                Shipment Status
                            </label>

                            <select name="status" class="form-select @error('status') is-invalid @enderror">

                                <option value="pending" {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>

                                    Pending

                                </option>

                                <option value="shipped" {{ old('status') == 'shipped' ? 'selected' : '' }}>

                                    Shipped

                                </option>

                            </select>

                            @error('status')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                </div>


                {{-- ================================= --}}
                {{-- RIGHT SIDE --}}
                {{-- ================================= --}}

                <div class="col-lg-4">

                    <div class="card border-0 shadow-sm sticky-top" style="top:20px;">


                        <div class="card-header bg-white py-3">

                            <h5 class="fw-bold mb-0">
                                Shipment Summary
                            </h5>

                        </div>


                        <div class="card-body">


                            {{-- Driver --}}
                            <div class="mb-3">

                                <small class="text-muted">
                                    Driver
                                </small>

                                <div class="fw-semibold">
                                    {{ $driver->name }}
                                </div>

                            </div>


                            {{-- Vehicle --}}
                            <div class="mb-3">

                                <small class="text-muted">
                                    Vehicle
                                </small>

                                <div class="fw-semibold">

                                    {{ $driver->vehicle_type }}

                                    <br>

                                    <small class="text-muted">
                                        {{ $driver->vehicle_number }}
                                    </small>

                                </div>

                            </div>


                            <hr>


                            {{-- Order --}}
                            <div class="mb-3">

                                <small class="text-muted">
                                    Buyer Order
                                </small>

                                <div class="fw-semibold">

                                    #{{ $buyerOrder->id }}

                                </div>

                            </div>


                            {{-- Crop --}}
                            <div class="mb-3">

                                <small class="text-muted">
                                    သီးနှံ
                                </small>

                                <div class="fw-semibold">

                                    {{ $buyerOrder->crop_name }}

                                </div>

                            </div>


                            {{-- Required --}}
                            <div class="mb-3">

                                <small class="text-muted">
                                    လိုအပ်သောပမာဏ
                                </small>

                                <div class="fw-semibold">

                                    {{ enToMmNumber(number_format($buyerOrder->quantity_required, 0)) }}

                                    {{-- {{ $buyerOrder->unit }} --}}
                                    @if ($buyerOrder->unit == 'basket')
                                                တင်း
                                            @elseif ($buyerOrder->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($buyerOrder->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($buyerOrder->unit == 'ton')
                                                တန်
                                            @endif

                                </div>

                            </div>


                            {{-- Total --}}
                            {{-- <div class="mb-4">

                                <small class="text-muted">
                                    ပို့ဆောင်မည့်ပမာဏ
                                </small>

                                <div class="fw-bold fs-4">

                                    <span id="summaryQuantity">
                                        0
                                    </span>

                                    {{ $buyerOrder->unit }}

                                </div>

                            </div> --}}

                            <input type="hidden" name="buyer_order_id" value="{{ $buyerOrder->id }}">

                            <input type="hidden" name="driver_id" value="{{ $driver->id }}">


                            <div id="submitButton" class="btn btn-warning w-100 py-2 my-3">
                                <small>ဆီဈေးအပြောင်းအလဲရှိပါကပြောင်းရန်</small>

                                <div class="py-2">
                                    <i class="fa-solid fa-truck-fast me-2"></i>

                                <a href="{{ route('broker#fuel#create', [
                                    'buyerOrderId' => $buyerOrder->id,
                                    'driver_id' => $driver->id,
                                ]) }}">ဆီဈေးသတ်မှတ်မည်</a>
                                </div>

                            </div>
                            {{-- Submit --}}
                            @if ($alreadyFuelType)
                                <button type="submit" id="submitButton" class="btn btn-primary w-100 py-2">

                                    <i class="fa-solid fa-truck-fast me-2"></i>

                                    Shipment ဖန်တီးမည်

                                </button>
                            @endif


                            <a href="{{ url()->previous() }}" class="btn btn-light border w-100 mt-2">

                                Cancel

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection
