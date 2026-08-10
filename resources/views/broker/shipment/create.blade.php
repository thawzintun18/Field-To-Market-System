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


        <form action="" method="POST">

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

                                <input type="hidden" name="driver_id" value="{{ $driver->id }}">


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
                                            value="{{ number_format($driver->load_capacity, 2) }}" readonly>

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


                                <input type="hidden" name="buyer_order_id" value="{{ $buyerOrder->id }}">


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
                                            value="{{ $buyerOrder->quantity_required }}" readonly>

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

                                    <input type="text" class="form-control" value="{{ $buyerOrder->delivery_city }}"
                                        readonly>

                                </div>


                                {{-- Delivery Location --}}
                                <div class="col-md-12">

                                    <label class="form-label">
                                        ပို့ဆောင်မည့်နေရာ
                                    </label>

                                    <textarea class="form-control" rows="3" readonly>{{ $buyerOrder->delivery_location }}</textarea>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- ================================= --}}
                    {{-- AUTO BATCH ALLOCATION --}}
                    {{-- ================================= --}}

                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">

                            <h5 class="fw-bold mb-0">

                                <i class="fa-solid fa-boxes-stacked me-2"></i>

                                ကုန်ပစ္စည်း Batch ခွဲဝေခြင်း

                            </h5>

                        </div>


                        <div class="card-body">


                            {{-- Buyer Order Requirement --}}
                            <div class="alert alert-light border mb-4">

                                <div class="row">

                                    <div class="col-md-6">

                                        <small class="text-muted">
                                            Buyer Order လိုအပ်ချက်
                                        </small>

                                        <div class="fw-bold fs-5">

                                            {{ number_format($buyerOrder->quantity_required, 3) }}

                                            {{ $buyerOrder->unit }}

                                        </div>

                                    </div>


                                    <div class="col-md-6">

                                        <small class="text-muted">
                                            Driver တင်ဆောင်နိုင်မှု
                                        </small>

                                        <div class="fw-bold fs-5">

                                            {{ number_format($driver->load_capacity, 2) }}

                                            kg

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- Auto Allocation Button --}}
                            <div class="d-flex justify-content-between align-items-center mb-3">

                                <div>

                                    <h6 class="fw-bold mb-1">
                                        Available Stock
                                    </h6>

                                    <small class="text-muted">
                                        Batch များမှ လိုအပ်သောပမာဏကို အလိုအလျောက်ခွဲဝေပါမည်။
                                    </small>

                                </div>


                                <button type="button" id="allocateBtn" class="btn btn-primary">

                                    <i class="fa-solid fa-wand-magic-sparkles me-1"></i>

                                    Auto Allocate

                                </button>

                            </div>


                            {{-- ================================= --}}
                            {{-- BATCH LIST --}}
                            {{-- ================================= --}}

                            <div id="allocationContainer">


                                {{-- Available Batches --}}
                                @foreach ($batch as $index => $item)
                                    <div class="allocation-row border rounded p-3 mb-3"
                                        data-batch-id="{{ $item->id }}" data-available="{{ $item->total_quantity }}"
                                        data-unit="{{ $item->unit }}" data-warehouse-id="{{ $item->warehouse_id }}"
                                        data-warehouse-name="{{ $item->warehouse_name }}">

                                        <div class="row align-items-center">

                                            {{-- Warehouse --}}
                                            <div class="col-md-4">

                                                <small class="text-muted">
                                                    Warehouse
                                                </small>

                                                <div class="fw-semibold">

                                                    {{ $item->warehouse_name ?? 'Warehouse မသိရှိပါ' }}

                                                </div>

                                            </div>


                                            {{-- Batch --}}
                                            <div class="col-md-3">

                                                <small class="text-muted">
                                                    Batch
                                                </small>

                                                <div class="fw-semibold">

                                                    {{ $item->batch_code }}

                                                </div>

                                                <small class="text-muted">

                                                    {{ $item->crop_name }}

                                                </small>

                                            </div>


                                            {{-- Available --}}
                                            <div class="col-md-2">

                                                <small class="text-muted">
                                                    လက်ကျန်
                                                </small>

                                                <div class="fw-semibold">

                                                    {{ number_format($item->total_quantity, 3) }}

                                                    {{ $item->unit }}

                                                </div>

                                            </div>


                                            {{-- Allocation --}}
                                            <div class="col-md-3">

                                                <label class="form-label mb-1">
                                                    ပို့မည့်ပမာဏ
                                                </label>

                                                <div class="input-group">

                                                    <input type="number" name="batch_quantity[]"
                                                        class="form-control allocation-quantity"
                                                        data-batch-id="{{ $item->id }}" min="0"
                                                        max="{{ $item->total_quantity }}" step="0.001" value="0">

                                                    <span class="input-group-text">

                                                        {{ $item->unit }}

                                                    </span>

                                                </div>


                                                <input type="hidden" name="batch_id[]" value="{{ $item->id }}">


                                                <input type="hidden" name="warehouse_id[]"
                                                    value="{{ $item->warehouse_id }}">


                                                <input type="hidden" name="unit[]" value="{{ $item->unit }}">


                                                <div class="text-danger small mt-1 allocation-warning"
                                                    style="display:none;">

                                                    Batch လက်ကျန်ထက် မကျော်ရပါ။

                                                </div>

                                            </div>

                                        </div>

                                    </div>
                                @endforeach


                                {{-- No Batch --}}
                                @if ($batch->count() == 0)
                                    <div class="text-center py-5">

                                        <i class="fa-solid fa-box-open fs-1 text-muted"></i>

                                        <p class="text-muted mt-3 mb-0">

                                            Available Batch မရှိသေးပါ။

                                        </p>

                                    </div>
                                @endif

                            </div>


                            {{-- ================================= --}}
                            {{-- ALLOCATION SUMMARY --}}
                            {{-- ================================= --}}

                            <div class="border-top pt-3 mt-4">


                                <div class="row">


                                    {{-- Required --}}
                                    <div class="col-md-4">

                                        <small class="text-muted">
                                            လိုအပ်သောပမာဏ
                                        </small>

                                        <div class="fw-bold">

                                            <span id="requiredQuantity">

                                                {{ number_format($buyerOrder->quantity_required, 3) }}

                                            </span>

                                            {{ $buyerOrder->unit }}

                                        </div>

                                    </div>


                                    {{-- Allocated --}}
                                    <div class="col-md-4">

                                        <small class="text-muted">
                                            ခွဲဝေပြီးပမာဏ
                                        </small>

                                        <div class="fw-bold text-primary">

                                            <span id="allocatedQuantity">
                                                0
                                            </span>

                                            {{ $buyerOrder->unit }}

                                        </div>

                                    </div>


                                    {{-- Remaining --}}
                                    <div class="col-md-4">

                                        <small class="text-muted">
                                            ကျန်ရှိသောပမာဏ
                                        </small>

                                        <div class="fw-bold text-danger">

                                            <span id="remainingQuantity">

                                                {{ number_format($buyerOrder->quantity_required, 3) }}

                                            </span>

                                            {{ $buyerOrder->unit }}

                                        </div>

                                    </div>

                                </div>


                                {{-- Progress --}}
                                <div class="progress mt-3" style="height:10px;">

                                    <div id="allocationProgress" class="progress-bar" role="progressbar"
                                        style="width:0%;">

                                    </div>

                                </div>


                                {{-- Error --}}
                                <div id="allocationError" class="alert alert-danger mt-3 mb-0" style="display:none;">

                                    <i class="fa-solid fa-circle-exclamation me-1"></i>

                                    Shipment ပို့ရန် လိုအပ်သောပမာဏ
                                    မပြည့်သေးပါ။

                                </div>


                                {{-- Capacity Error --}}
                                <div id="capacityError" class="alert alert-danger mt-3 mb-0" style="display:none;">

                                    <i class="fa-solid fa-triangle-exclamation me-1"></i>

                                    Driver ၏ တင်ဆောင်နိုင်မှုထက်
                                    ပို့ဆောင်မည့်ပမာဏ မကျော်ရပါ။

                                </div>

                            </div>

                        </div>

                    </div>



                    {{-- ================================= --}}
                    {{-- LOCATION --}}
                    {{-- ================================= --}}

                    <div class="card border-0 shadow-sm mb-4">

                        <div class="card-header bg-white py-3">

                            <h5 class="fw-bold mb-0">

                                <i class="fa-solid fa-location-dot me-2"></i>

                                ပို့ဆောင်မည့်အချက်အလက်

                            </h5>

                        </div>


                        <div class="card-body">

                            <div class="row">


                                {{-- From --}}
                                <div class="col-md-6 mb-3">

                                    <div class="col-md-12 mb-3">

                                        <label class="form-label fw-semibold">
                                            စတင်ယူမည့်နေရာများ
                                        </label>

                                        <div id="warehouseRoute" class="border rounded p-3 bg-light">

                                            <div class="text-muted">
                                                Auto Allocation လုပ်ပြီးနောက်
                                                ကုန်ပစ္စည်းယူမည့် Warehouse များကို ပြသပါမည်။
                                            </div>

                                        </div>

                                        <input type="hidden" name="from_location" id="from_location"
                                            value="{{ old('from_location') }}">

                                    </div>

                                    @error('from_location')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- To --}}
                                <div class="col-md-6 mb-3">

                                    <div class="col-md-12 mb-3">

                                        <label class="form-label fw-semibold">
                                            ပို့ဆောင်မည့်နေရာ
                                        </label>

                                        <textarea name="to_location" id="to_location" rows="3" class="form-control" readonly>{{ $buyerOrder->delivery_city }} - {{ $buyerOrder->delivery_location }}</textarea>

                                    </div>

                                    @error('to_location')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                {{-- Distance --}}
                                <div class="col-md-6 mb-3">

                                    <div class="input-group">

                                        <div class="col-md-6 mb-3">

                                            <label class="form-label fw-semibold">
                                                ခန့်မှန်းအကွာအဝေး
                                            </label>

                                            <div class="input-group">

                                                <input type="text" id="distance_km" name="distance_km"
                                                    class="form-control" value="{{ old('distance_km') }}" readonly>

                                                <span class="input-group-text">
                                                    km
                                                </span>

                                            </div>

                                            <small class="text-muted">
                                                Warehouse များနှင့် Buyer Location အပေါ်မူတည်၍
                                                အလိုအလျောက်တွက်ချက်ပါမည်။
                                            </small>

                                        </div>



                                    </div>

                                    @error('distance_km')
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

                                        <input type="number" name="delivery_fee" value="{{ old('delivery_fee') }}"
                                            min="0" step="0.01"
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

                                    {{ $buyerOrder->quantity_required }}

                                    {{ $buyerOrder->unit }}

                                </div>

                            </div>


                            {{-- Total --}}
                            <div class="mb-4">

                                <small class="text-muted">
                                    ပို့ဆောင်မည့်ပမာဏ
                                </small>

                                <div class="fw-bold fs-4">

                                    <span id="summaryQuantity">
                                        0
                                    </span>

                                    {{ $buyerOrder->unit }}

                                </div>

                            </div>


                            {{-- Submit --}}
                            <button type="submit" id="submitButton" class="btn btn-primary w-100 py-2">

                                <i class="fa-solid fa-truck-fast me-2"></i>

                                Shipment ဖန်တီးမည်

                            </button>


                            <a href="{{ url()->previous() }}" class="btn btn-light border w-100 mt-2">

                                Cancel

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>


    {{-- ========================================= --}}
    {{-- JAVASCRIPT --}}
    {{-- ========================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const allocateBtn = document.getElementById('allocateBtn');

            const quantities = document.querySelectorAll('.allocation-quantity');

            const requiredQuantity =
                parseFloat("{{ $buyerOrder->quantity_required }}") || 0;

            const driverCapacity =
                parseFloat("{{ $driver->load_capacity }}") || 0;

            const allocatedQuantity =
                document.getElementById('allocatedQuantity');

            const remainingQuantity =
                document.getElementById('remainingQuantity');

            const progress =
                document.getElementById('allocationProgress');

            const allocationError =
                document.getElementById('allocationError');

            const capacityError =
                document.getElementById('capacityError');

            const warehouseRoute =
                document.getElementById('warehouseRoute');

            const fromLocation =
                document.getElementById('from_location');

            const submitButton =
                document.getElementById('submitButton');


            // =========================================
            // CALCULATE ALLOCATION
            // =========================================

            function calculateAllocation() {

                let total = 0;

                let warehouses = [];


                quantities.forEach(function(input) {

                    const quantity =
                        parseFloat(input.value) || 0;

                    total += quantity;


                    // ===============================
                    // Batch validation
                    // ===============================

                    const max =
                        parseFloat(input.max) || 0;

                    const row =
                        input.closest('.allocation-row');

                    const warning =
                        row.querySelector('.allocation-warning');


                    if (quantity > max) {

                        input.classList.add('is-invalid');

                        warning.style.display = 'block';

                    } else {

                        input.classList.remove('is-invalid');

                        warning.style.display = 'none';

                    }


                    // ===============================
                    // Warehouse
                    // ===============================

                    if (quantity > 0) {

                        const warehouseName =
                            row.dataset.warehouseName;

                        const warehouseId =
                            row.dataset.warehouseId;


                        if (
                            warehouseName &&
                            !warehouses.some(
                                warehouse =>
                                warehouse.id == warehouseId
                            )
                        ) {

                            warehouses.push({

                                id: warehouseId,

                                name: warehouseName

                            });

                        }

                    }

                });


                // =========================================
                // Quantity
                // =========================================

                allocatedQuantity.innerText =
                    total.toFixed(3);


                const remaining =
                    Math.max(
                        requiredQuantity - total,
                        0
                    );


                remainingQuantity.innerText =
                    remaining.toFixed(3);


                // =========================================
                // Progress
                // =========================================

                let percentage = 0;

                if (requiredQuantity > 0) {

                    percentage =
                        (total / requiredQuantity) * 100;

                }

                percentage =
                    Math.min(percentage, 100);


                progress.style.width =
                    percentage + '%';


                // =========================================
                // Required quantity validation
                // =========================================

                if (total < requiredQuantity) {

                    allocationError.style.display =
                        'block';

                } else {

                    allocationError.style.display =
                        'none';

                }


                // =========================================
                // Driver capacity validation
                // =========================================

                if (total > driverCapacity) {

                    capacityError.style.display =
                        'block';

                } else {

                    capacityError.style.display =
                        'none';

                }


                // =========================================
                // Warehouse Route
                // =========================================

                if (warehouses.length > 0) {

                    const warehouseNames =
                        warehouses.map(
                            warehouse => warehouse.name
                        );


                    warehouseRoute.innerHTML = `

                <div class="fw-semibold">

                    <i class="fa-solid fa-warehouse me-2"></i>

                    ${warehouseNames.join(' → ')}

                </div>

                <small class="text-muted">

                    ${warehouses.length}
                    Warehouse မှ ပစ္စည်းယူမည်။

                </small>

            `;


                    // DB ထဲသိမ်းရန်
                    fromLocation.value =
                        warehouseNames.join(' → ');

                } else {

                    warehouseRoute.innerHTML = `

                <div class="text-muted">

                    Auto Allocation လုပ်ပြီးနောက်
                    Warehouse များကို ပြသပါမည်။

                </div>

            `;


                    fromLocation.value = '';

                }


                // =========================================
                // Submit Button
                // =========================================

                const hasInvalidBatch =
                    Array.from(quantities).some(function(input) {

                        const value =
                            parseFloat(input.value) || 0;

                        const max =
                            parseFloat(input.max) || 0;

                        return value > max;

                    });


                if (
                    total !== requiredQuantity ||
                    total > driverCapacity ||
                    hasInvalidBatch
                ) {

                    submitButton.disabled = true;

                } else {

                    submitButton.disabled = false;

                }

            }


            // =========================================
            // AUTO ALLOCATION
            // =========================================

            allocateBtn.addEventListener(
                'click',
                function() {

                    let remaining =
                        Math.min(
                            requiredQuantity,
                            driverCapacity
                        );


                    // Reset
                    quantities.forEach(function(input) {

                        input.value = 0;

                    });


                    // Allocate Batch by Batch
                    quantities.forEach(function(input) {

                        if (remaining <= 0) {

                            return;

                        }


                        const available =
                            parseFloat(input.max) || 0;


                        const allocation =
                            Math.min(
                                available,
                                remaining
                            );


                        input.value =
                            allocation.toFixed(3);


                        remaining -= allocation;

                    });


                    calculateAllocation();

                }
            );


            // =========================================
            // MANUAL ALLOCATION
            // =========================================

            quantities.forEach(function(input) {

                input.addEventListener(
                    'input',
                    calculateAllocation
                );

            });


            // =========================================
            // INITIAL
            // =========================================

            calculateAllocation();

        });
    </script>

@endsection
