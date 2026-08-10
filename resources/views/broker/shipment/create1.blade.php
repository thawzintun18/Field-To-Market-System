 @extends('broker.layout.main')

@section('content')

<div class="container">

    {{-- ===================================== --}}
    {{-- HEADER --}}
    {{-- ===================================== --}}

    <div class="d-flex justify-content-between align-items-center my-4">

        <div>
            <h3 class="fw-bold mb-1">
                Shipment ဖန်တီးခြင်း
            </h3>

            <p class="text-muted mb-0">
                ကုန်ပစ္စည်းပို့ဆောင်ရန် Shipment အချက်အလက်များ ဖြည့်ပါ
            </p>
        </div>

        <a href="{{ url()->previous() }}"
            class="btn btn-light border">

            <i class="fa-solid fa-arrow-left me-1"></i>
            ပြန်သွားမည်

        </a>

    </div>


    {{-- ===================================== --}}
    {{-- VALIDATION ERROR --}}
    {{-- ===================================== --}}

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


    <form action="{{ route('broker#shipment#store') }}"
        method="POST">

        @csrf

        <div class="row">


            {{-- ===================================== --}}
            {{-- LEFT SIDE --}}
            {{-- ===================================== --}}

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

                            {{-- Driver ID --}}
                            <input type="hidden"
                                name="driver_id"
                                value="{{ $driver->id }}">


                            {{-- Driver Name --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    ယာဉ်မောင်းသူအမည်
                                </label>

                                <input type="text"
                                    class="form-control"
                                    value="{{ $driver->name }}"
                                    readonly>

                            </div>


                            {{-- Phone --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    ဖုန်းနံပါတ်
                                </label>

                                <input type="text"
                                    class="form-control"
                                    value="{{ $driver->phone }}"
                                    readonly>

                            </div>


                            {{-- Vehicle --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    ယာဉ်အမျိုးအစား
                                </label>

                                <input type="text"
                                    class="form-control"
                                    value="{{ $driver->vehicle_type }}"
                                    readonly>

                            </div>


                            {{-- Vehicle Number --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    ယာဉ်နံပါတ်
                                </label>

                                <input type="text"
                                    class="form-control"
                                    value="{{ $driver->vehicle_number }}"
                                    readonly>

                            </div>


                            {{-- Capacity --}}
                            <div class="col-md-12">

                                <label class="form-label">
                                    အများဆုံးတင်ဆောင်နိုင်သောပမာဏ
                                </label>

                                <div class="input-group">

                                    <input type="text"
                                        id="driver_capacity"
                                        class="form-control"
                                        value="{{ $driver->load_capacity }}"
                                        readonly>

                                    <span class="input-group-text">
                                        kg
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ================================= --}}
                {{-- BUYER ORDER INFORMATION --}}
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


                            {{-- Buyer Order ID --}}
                            <input type="hidden"
                                name="buyer_order_id"
                                value="{{ $buyerOrder->id }}">


                            {{-- Order ID --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Order ID
                                </label>

                                <input type="text"
                                    class="form-control"
                                    value="Order #{{ $buyerOrder->id }}"
                                    readonly>

                            </div>


                            {{-- Crop --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    သီးနှံ
                                </label>

                                <input type="text"
                                    class="form-control"
                                    value="{{ $buyerOrder->crop_name }}"
                                    readonly>

                            </div>


                            {{-- Required Quantity --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    လိုအပ်သောပမာဏ
                                </label>

                                <div class="input-group">

                                    <input type="text"
                                        id="required_quantity"
                                        class="form-control"
                                        value="{{ $buyerOrder->quantity_required }}"
                                        readonly>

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

                                <input type="text"
                                    class="form-control"
                                    value="{{ $buyerOrder->delivery_city }}"
                                    readonly>

                            </div>


                            {{-- Delivery Location --}}
                            <div class="col-md-12 mb-3">

                                <label class="form-label">
                                    ပို့ဆောင်မည့်နေရာ
                                </label>

                                <textarea
                                    class="form-control"
                                    rows="3"
                                    readonly>{{ $buyerOrder->delivery_location }}</textarea>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ================================= --}}
                {{-- SHIPMENT INFORMATION --}}
                {{-- ================================= --}}

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">

                        <h5 class="fw-bold mb-0">

                            <i class="fa-solid fa-truck-fast me-2"></i>

                            Shipment အချက်အလက်

                        </h5>

                    </div>


                    <div class="card-body">

                        <div class="row">


                            {{-- Quantity --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    ပို့ဆောင်မည့်ပမာဏ
                                </label>

                                <div class="input-group">

                                    <input type="number"
                                        name="quantity_shipped"
                                        id="quantity_shipped"
                                        value="{{ old('quantity_shipped') }}"
                                        min="0"
                                        step="0.001"
                                        class="form-control @error('quantity_shipped') is-invalid @enderror"
                                        placeholder="ပို့ဆောင်မည့်ပမာဏ">

                                    <span class="input-group-text">
                                        {{ $buyerOrder->unit }}
                                    </span>

                                </div>

                                @error('quantity_shipped')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                                <div id="quantityWarning"
                                    class="text-danger small mt-1"
                                    style="display:none;">

                                    ပို့ဆောင်မည့်ပမာဏသည်
                                    Driver ၏ တင်ဆောင်နိုင်မှုထက်
                                    မကျော်ရပါ။

                                </div>

                            </div>


                            {{-- Distance --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    ခရီးအကွာအဝေး
                                </label>

                                <div class="input-group">

                                    <input type="number"
                                        name="distance_km"
                                        value="{{ old('distance_km') }}"
                                        min="0"
                                        step="0.01"
                                        class="form-control @error('distance_km') is-invalid @enderror"
                                        placeholder="ဥပမာ - 120">

                                    <span class="input-group-text">
                                        km
                                    </span>

                                </div>

                                @error('distance_km')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- From Location --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    စတင်ယူမည့်နေရာ
                                </label>

                                <textarea
                                    name="from_location"
                                    rows="4"
                                    class="form-control @error('from_location') is-invalid @enderror"
                                    placeholder="ကုန်ပစ္စည်း စတင်ယူမည့်နေရာ">{{ old('from_location') }}</textarea>

                                @error('from_location')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- To Location --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    ပို့ဆောင်မည့်နေရာ
                                </label>

                                <textarea
                                    name="to_location"
                                    rows="4"
                                    class="form-control @error('to_location') is-invalid @enderror"
                                    placeholder="ကုန်ပစ္စည်း ပို့ဆောင်မည့်နေရာ">{{ old('to_location', $buyerOrder->delivery_location) }}</textarea>

                                @error('to_location')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Delivery Fee --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    ပို့ဆောင်ခ
                                </label>

                                <div class="input-group">

                                    <input type="number"
                                        name="delivery_fee"
                                        value="{{ old('delivery_fee') }}"
                                        min="0"
                                        step="0.01"
                                        class="form-control @error('delivery_fee') is-invalid @enderror"
                                        placeholder="ပို့ဆောင်ခထည့်ပါ">

                                    <span class="input-group-text">
                                        ကျပ်
                                    </span>

                                </div>

                                @error('delivery_fee')

                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>

                                @enderror

                            </div>


                            {{-- Status --}}
                            <div class="col-md-6 mb-3">

                                <label class="form-label fw-semibold">
                                    Shipment Status
                                </label>

                                <select name="status"
                                    class="form-select @error('status') is-invalid @enderror">

                                    <option value="pending"
                                        {{ old('status', 'pending') == 'pending' ? 'selected' : '' }}>
                                        Pending
                                    </option>

                                    <option value="shipped"
                                        {{ old('status') == 'shipped' ? 'selected' : '' }}>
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

                </div>

            </div>


            {{-- ===================================== --}}
            {{-- RIGHT SIDE --}}
            {{-- ===================================== --}}

            <div class="col-lg-4">

                <div class="card border-0 shadow-sm sticky-top"
                    style="top:20px;">

                    <div class="card-header bg-white py-3">

                        <h5 class="fw-bold mb-0">
                            Shipment Summary
                        </h5>

                    </div>


                    <div class="card-body">


                        {{-- Status --}}
                        <div class="mb-3">

                            <small class="text-muted">
                                Status
                            </small>

                            <div class="mt-1">

                                <span class="badge bg-warning text-dark">
                                    Pending
                                </span>

                            </div>

                        </div>

                        <hr>


                        {{-- Driver --}}
                        <div class="mb-3">

                            <small class="text-muted">
                                ယာဉ်မောင်းသူ
                            </small>

                            <div class="fw-semibold">
                                {{ $driver->name }}
                            </div>

                        </div>


                        {{-- Vehicle --}}
                        <div class="mb-3">

                            <small class="text-muted">
                                ယာဉ်
                            </small>

                            <div class="fw-semibold">

                                {{ $driver->vehicle_type }}

                                <br>

                                <small class="text-muted">
                                    {{ $driver->vehicle_number }}
                                </small>

                            </div>

                        </div>


                        {{-- Buyer Order --}}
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


                        {{-- Quantity --}}
                        <div class="mb-4">

                            <small class="text-muted">
                                ပို့ဆောင်မည့်ပမာဏ
                            </small>

                            <div class="fw-bold fs-5">

                                <span id="summaryQuantity">
                                    0
                                </span>

                                {{ $buyerOrder->unit }}

                            </div>

                        </div>


                        {{-- Submit --}}
                        <button type="submit"
                            id="submitButton"
                            class="btn btn-primary w-100 py-2">

                            <i class="fa-solid fa-truck-fast me-2"></i>

                            Shipment ဖန်တီးမည်

                        </button>


                        <a href="{{ url()->previous() }}"
                            class="btn btn-light border w-100 mt-2">

                            Cancel

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>


{{-- ===================================== --}}
{{-- JAVASCRIPT --}}
{{-- ===================================== --}}

<script>

    const quantityInput =
        document.getElementById('quantity_shipped');

    const summaryQuantity =
        document.getElementById('summaryQuantity');

    const quantityWarning =
        document.getElementById('quantityWarning');

    const submitButton =
        document.getElementById('submitButton');

    const driverCapacity =
        parseFloat("{{ $driver->load_capacity }}") || 0;


    quantityInput.addEventListener('input', function () {

        const quantity =
            parseFloat(this.value) || 0;

        summaryQuantity.innerText =
            this.value || 0;


        if (quantity > driverCapacity) {

            quantityWarning.style.display = 'block';

            quantityInput.classList.add('is-invalid');

            submitButton.disabled = true;

        } else {

            quantityWarning.style.display = 'none';

            quantityInput.classList.remove('is-invalid');

            submitButton.disabled = false;

        }

    });


    // Old value
    document.addEventListener('DOMContentLoaded', function () {

        if (quantityInput.value) {

            quantityInput.dispatchEvent(
                new Event('input')
            );

        }

    });

</script>

@endsection
