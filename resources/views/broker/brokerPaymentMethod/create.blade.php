@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ငွေလက်ခံအကောင့်စာရင်း
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb align-items-center mb-0 lh-1">
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('broker#brokerDashboard') }}">
                            <i class="ri-home-8-line fs-15 text-primary me-1">
                            </i>
                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>
                        </a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            ငွေလက်ခံအကောင့်စာရင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>




        <div class="payment-page">

            <div class="row g-4">

                {{-- ================================
             ADD PAYMENT METHOD
        ================================= --}}
                <div class="col-md-4">

                    <div class="payment-card payment-form-card">

                        <div class="payment-title">
                            <div class="payment-title-icon">
                                <i class="fa-solid fa-wallet"></i>
                            </div>

                            <div>
                                <h4>ငွေလက်ခံအကောင့်</h4>
                                <p>ငွေလက်ခံနည်းလမ်း ထည့်သွင်းရန်</p>
                            </div>
                        </div>

                        <form action="{{ route('brokerPaymentMethod#create') }}" method="post">
                            @csrf

                            {{-- Payment Method --}}
                            <div class="payment-form-group">

                                <label class="form-label">
                                    <i class="fa-solid fa-credit-card"></i>
                                    ငွေလက်ခံနည်းလမ်း
                                </label>

                                <select name="method_type" id="method_type"
                                    class="payment-select @error('method_type') is-invalid @enderror">

                                    <option value="">
                                        ငွေလက်ခံနည်းလမ်း ရွေးချယ်ပါ
                                    </option>

                                    <option value="KBZPay" {{ old('method_type') == 'KBZPay' ? 'selected' : '' }}>
                                        KBZ Pay
                                    </option>

                                    <option value="WavePay" {{ old('method_type') == 'WavePay' ? 'selected' : '' }}>
                                        Wave Pay
                                    </option>

                                    <option value="AYAPay" {{ old('method_type') == 'AYAPay' ? 'selected' : '' }}>
                                        AYA Pay
                                    </option>

                                    <option value="YomaBank" {{ old('method_type') == 'YomaBank' ? 'selected' : '' }}>
                                        Yoma Bank
                                    </option>

                                    <option value="CBBank" {{ old('method_type') == 'CBBank' ? 'selected' : '' }}>
                                        CB Bank
                                    </option>

                                </select>

                                @error('method_type')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Account Name --}}
                            <div class="payment-form-group">

                                <label class="form-label">
                                    <i class="fa-solid fa-user"></i>
                                    အကောင့်အမည်
                                </label>

                                <input type="text" name="account_name" value="{{ old('account_name') }}"
                                    class="payment-input @error('account_name') is-invalid @enderror"
                                    placeholder="အကောင့်အမည်ထည့်ရန်" />

                                @error('account_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Account Number --}}
                            <div class="payment-form-group">

                                <label class="form-label">
                                    <i class="fa-solid fa-hashtag"></i>
                                    အကောင့်နံပါတ်
                                </label>

                                <input type="text" name="account_number" value="{{ old('account_number') }}"
                                    class="payment-input @error('account_number') is-invalid @enderror"
                                    placeholder="အကောင့်နံပါတ်ထည့်ရန်" />

                                @error('account_number')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- Submit --}}
                            <div class="mt-4">

                                <button id="submitBtn" class="payment-submit" type="submit">
                                    <i class="fa-solid fa-circle-plus"></i>
                                    ငွေလက်ခံအကောင့် ထည့်သွင်းမည်
                                </button>

                            </div>

                        </form>

                    </div>

                </div>


                {{-- ================================
             PAYMENT ACCOUNT TABLE
        ================================= --}}
                <div class="col-md-8">

                    <div class="payment-card payment-table-card">

                        {{-- Table Header --}}
                        <div class="payment-table-header">

                            <div class="payment-table-title">

                                <div class="payment-table-title-icon">
                                    <i class="fa-solid fa-building-columns"></i>
                                </div>

                                <div>
                                    <h5>ငွေလက်ခံအကောင့်များ</h5>
                                    <span>ထည့်သွင်းထားသော ငွေလက်ခံအကောင့်များ</span>
                                </div>

                            </div>

                        </div>


                        {{-- Table --}}
                        <div class="payment-table-wrapper">

                            <div class="table-responsive">

                                <table class="table payment-table align-middle w-100">

                                    <thead>

                                        <tr>

                                            <th>
                                                ငွေလက်ခံနည်းလမ်း
                                            </th>

                                            <th>
                                                အကောင့်အမည်
                                            </th>

                                            <th>
                                                အကောင့်နံပါတ်
                                            </th>

                                            <th>
                                                အခြေအနေ
                                            </th>

                                            <th class="text-end">
                                                လုပ်ဆောင်ချက်
                                            </th>

                                        </tr>

                                    </thead>


                                    <tbody>

                                        @if ($brokerPayment->count() > 0)
                                            @foreach ($brokerPayment as $item)
                                                <tr>

                                                    {{-- Method --}}
                                                    <td>

                                                        <span class="method-badge">

                                                            @if ($item->method_type == 'KBZPay')
                                                                <i class="fa-solid fa-mobile-screen-button"></i>
                                                            @elseif($item->method_type == 'WavePay')
                                                                <i class="fa-solid fa-wave-square"></i>
                                                            @elseif($item->method_type == 'AYAPay')
                                                                <i class="fa-solid fa-mobile-screen-button"></i>
                                                            @else
                                                                <i class="fa-solid fa-building-columns"></i>
                                                            @endif

                                                            {{ $item->method_type }}

                                                        </span>

                                                    </td>


                                                    {{-- Account Name --}}
                                                    <td>
                                                        <strong>
                                                            {{ $item->account_name }}
                                                        </strong>
                                                    </td>


                                                    {{-- Account Number --}}
                                                    <td>
                                                        {{ $item->account_number }}
                                                    </td>


                                                    {{-- Status --}}
                                                    <td>

                                                        @if ($item->status == 'pending')
                                                            <span class="payment-status status-pending">
                                                                Admin ခွင့်ပြုချက်ကို စောင့်ဆိုင်းနေသည်
                                                            </span>
                                                        @elseif($item->status == 'active')
                                                            <span class="payment-status status-active">
                                                                အသုံးပြုနေသည်
                                                            </span>
                                                        @elseif($item->status == 'inactive')
                                                            <span class="payment-status status-inactive">
                                                                အသုံးမပြုပါ
                                                            </span>
                                                        @elseif($item->status == 'rejected')
                                                            <span class="payment-status status-rejected">
                                                                ငြင်းပယ်ထားသည်
                                                            </span>
                                                        @endif

                                                    </td>


                                                    {{-- Actions --}}
                                                    <td>

                                                        <div class="payment-actions">

                                                            <a href="{{ route('brokerPaymentMethod#edit', $item->id) }}"
                                                                class="payment-action payment-edit" title="ပြင်ဆင်ရန်">
                                                                <i class="fa-solid fa-pen-to-square"></i>
                                                            </a>


                                                            <button type="button" class="payment-action payment-delete"
                                                                onclick="DeleteData({{ $item->id }})" title="ဖျက်ရန်">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>

                                                        </div>

                                                    </td>

                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>

                                                <td colspan="5" class="payment-empty">

                                                    <div class="payment-empty-icon">
                                                        <i class="fa-solid fa-wallet"></i>
                                                    </div>

                                                    <div class="payment-empty-text">
                                                        ငွေလက်ခံအကောင့်မရှိသေးပါ
                                                    </div>

                                                </td>

                                            </tr>
                                        @endif

                                    </tbody>

                                </table>

                            </div>

                        </div>


                        {{-- Pagination --}}
                        <div class="payment-pagination d-flex justify-content-center justify-content-sm-end">

                            <span>
                                {{ $brokerPayment->links() }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection


@section('DeleteData')
    <script>
        function DeleteData(id) {
            Swal.fire({
                title: "သေချာပါသလား?",
                text: "ဖျက်ပြီးပါက ပြန်လည်ရယူ၍ မရနိုင်ပါ။",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "ဖျက်မည်",
                cancelButtonText: "မဖျက်တော့ပါ"
            }).then((result) => {

                if (result.isConfirmed) {

                    Swal.fire({
                        title: "ဖျက်ပြီးပါပြီ!",
                        text: "ငွေလက်ခံအကောင့်ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/broker/brokerPaymentMethod/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection
