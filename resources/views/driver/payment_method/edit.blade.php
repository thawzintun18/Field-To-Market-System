@extends('driver.layouts.main')

@section('content')
    <form action="{{ route('driver#paymentMethodUpdate') }}" method="POST">

        @csrf

        <input type="hidden" name="id" value="{{ $paymentMethod->id }}">


        <div class="mb-3">

            <label class="form-label fw-semibold">
                Payment Method
            </label>

            <select name="method_type" class="form-select">

                <option value="KBZ Pay"
                    {{ $paymentMethod->method_type == 'KBZ Pay' ? 'selected' : '' }}>
                    KBZ Pay
                </option>

                <option value="Wave Pay"
                    {{ $paymentMethod->method_type == 'Wave Pay' ? 'selected' : '' }}>
                    Wave Pay
                </option>

                <option value="KBZ Bank"
                    {{ $paymentMethod->method_type == 'KBZ Bank' ? 'selected' : '' }}>
                    KBZ Bank
                </option>

                <option value="AYA Bank"
                    {{ $paymentMethod->method_type == 'AYA Bank' ? 'selected' : '' }}>
                    AYA Bank
                </option>

                <option value="CB Bank"
                    {{ $paymentMethod->method_type == 'CB Bank' ? 'selected' : '' }}>
                    CB Bank
                </option>

            </select>

        </div>


        <div class="mb-3">

            <label class="form-label fw-semibold">
                Account Name
            </label>

            <input type="text" name="account_name"
                value="{{ old('account_name', $paymentMethod->account_name) }}"
                class="form-control">

        </div>


        <div class="mb-4">

            <label class="form-label fw-semibold">
                Account Number
            </label>

            <input type="text" name="account_number"
                value="{{ old('account_number', $paymentMethod->account_number) }}"
                class="form-control">

        </div>


        <div class="alert alert-warning">

            <i class="fa-solid fa-triangle-exclamation me-1"></i>

            အချက်အလက်ပြင်ဆင်ပြီးပါက Admin မှ
            ပြန်လည်အတည်ပြုရန် လိုအပ်ပါမည်။

        </div>


        <button type="submit" class="btn btn-primary w-100">

            <i class="fa-solid fa-save me-1"></i>

            ပြင်ဆင်ပြီး သိမ်းမည်

        </button>

    </form>
@endsection
