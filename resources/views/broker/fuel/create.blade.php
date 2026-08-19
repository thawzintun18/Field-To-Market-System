@extends('broker.layout.main')

@section('content')
    <div class="container">

        <div class="d-flex justify-content-between align-items-center my-4">

            <div>
                <h3 class="fw-bold mb-1">
                    ဆီဈေး သတ်မှတ်ခြင်း
                </h3>

                <p class="text-muted mb-0">
                    ဆီဈေး သတ်မှတ်ရန် အချက်အလက်များ ဖြည့်ပါ
                </p>
            </div>

            <a href="{{ url()->previous() }}" class="btn btn-light border">

                <i class="fa-solid fa-arrow-left me-1"></i>
                ပြန်သွားမည်

            </a>

        </div>


        <div class="card shadow-sm">

            <div class="card-header">
                <h5 class="mb-0">
                    ဆီဈေး သတ်မှတ်ရန်
                </h5>
            </div>

            <div class="card-body">

                <form action="{{ route('broker#fuel#store') }}" method="POST">
                    @csrf

                    <input type="hidden" name="buyerOrderId" value="{{$buyerOrderId}}">
                    <input type="hidden" name="driver_id" value="{{$driver_id}}">

                    @foreach ($fuelTypes as $fuelType)
                        @php
                            $fuelPrice = $fuelPrices->firstWhere('fuel_type', $fuelType);
                        @endphp

                        <div class="mb-3">
                            <label for="effective_date" class="form-label">
                                ရက်စွဲ
                            </label>

                            <div class="input-group">
                                <input type="date" name="effective_date" id="effective_date"
                                    class="form-control @error('effective_date') is-invalid @enderror"
                                    value="{{ old('effective_date', date('Y-m-d')) }}">

                                <button type="button" class="btn btn-outline-primary" onclick="setToday()">
                                    Today
                                </button>
                            </div>

                            @error('effective_date')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row align-items-center mb-3">

                            {{-- Fuel Type --}}
                            <div class="col-md-6">
                                <label class="form-label mb-0">
                                    ဆီအမျိူးအစား
                                </label>

                                <input type="text" class="form-control" value="{{ $fuelType }}" readonly>

                                <input type="hidden" name="fuel_type[]" value="{{ $fuelType }}">
                            </div>


                            {{-- Price --}}
                            <div class="col-md-6">
                                <label class="form-label mb-0">
                                    တစ်လီတာဈေးနှုန်း
                                </label>

                                <div class="input-group">

                                    <input type="number" name="price_per_liter[]"
                                        class="form-control @error('price_per_liter.' . $loop->index) is-invalid @enderror"
                                        value="{{ old('price_per_liter.' . $loop->index, $fuelPrice->price_per_liter ?? '') }}"
                                        step="0.01" min="0" placeholder="Price ထည့်ပါ">

                                    <span class="input-group-text">
                                        ကျပ် / လီတာ
                                    </span>

                                </div>

                                @error('price_per_liter.' . $loop->index)
                                    <div class="text-danger small">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>

                        </div>
                    @endforeach


                    <div class="text-end mt-4">

                        <button type="submit" class="btn btn-primary">
                            <i class="fa-solid fa-save me-1"></i>
                            Save All
                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        function setToday() {
            const today = new Date();

            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            const day = String(today.getDate()).padStart(2, '0');

            document.getElementById('effective_date').value =
                `${year}-${month}-${day}`;
        }
    </script>
@endsection
