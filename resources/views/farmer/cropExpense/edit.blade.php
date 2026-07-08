@extends('farmer.layout.main')

@section('content')
<div class="container">

    <div class="d-md-flex justify-content-between my-5">
        <h3 class="fw-bold">
            {{ $cropExpense->name }} စိုက်ခင်း အတွက်ကုန်ကျစရိတ်ပြင်ဆင်နိုင်ပါသည်
        </h3>

        <a href="{{ route('farmer-crop#list') }}"
           class="btn btn-success rounded-5 px-5">
            နောက်သို့
        </a>
    </div>

    <div class="row">
        <div class="col-md-8 offset-md-2">

            <div class="card">
                <div class="card-body">

                    <form action="{{ route('farmer#updateCropExpense', $cropExpense->id) }}"
                          method="POST"
                          enctype="multipart/form-data">

                        @csrf

                        <input type="hidden" name="cropExpenseId" value="{{ $cropExpense->id }}">
                        <input type="hidden"
                               name="farmer_crop_id"
                               value="{{ $cropExpense->farmer_crop_id }}">

                        {{-- Crop Name --}}
                        <div class="my-4">
                            <label class="form-label">စိုက်ခင်းအမည်</label>
                            <input type="text"
                                   value="{{ $cropExpense->name }}"
                                   class="form-control"
                                   readonly>
                        </div>

                        {{-- Date --}}
                        <div class="my-4">
                            <label class="form-label">ကုန်ကျသည့်နေ့</label>
                            <input type="date"
                                   name="date"
                                   value="{{ old('date', $cropExpense->expense_date) }}"
                                   class="form-control @error('date') is-invalid @enderror">

                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Expense Type --}}
                        <div class="my-4">
                            <label class="form-label">ကုန်ကျစရိတ်အမျိုးအစား</label>
                            <input type="text"
                                   name="expenseType"
                                   value="{{ old('expenseType', $cropExpense->expense_type) }}"
                                   class="form-control @error('expenseType') is-invalid @enderror">

                            @error('expenseType')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="my-4">
                            <label class="form-label">အသေးစိတ်</label>
                            <textarea name="description"
                                      rows="4"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $cropExpense->description) }}</textarea>

                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Amount --}}
                        <div class="my-4">
                            <label class="form-label">ကုန်ကျငွေ</label>
                            <input type="number"
                                   name="amount"
                                   value="{{ old('amount', $cropExpense->amount) }}"
                                   class="form-control @error('amount') is-invalid @enderror">

                            @error('amount')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Receipt Image --}}
                        <div class="my-4">
                            <label class="form-label">ပြေစာပုံ</label>

                            <input type="file"
                                   name="receiptImage"
                                   accept="image/*"
                                   class="form-control @error('receiptImage') is-invalid @enderror"
                                   onchange="loadFile(event)">

                            @error('receiptImage')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Preview Image --}}
                        <div class="text-center my-3">
                            @if ($cropExpense->receipt_image)
                                <img id="output"
                                     src="{{ asset('CropExpenseReceiptImages/' . $cropExpense->receipt_image) }}"
                                     width="230"
                                     height="200"
                                     class="rounded">
                            @else
                                <img id="output"
                                     style="display:none;"
                                     width="230"
                                     height="200"
                                     class="rounded">
                            @endif
                        </div>

                        {{-- Submit --}}
                        <div class="text-center">
                            <button class="btn btn-warning rounded-5 px-5">
                                ပြင်ဆင်မည်
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
