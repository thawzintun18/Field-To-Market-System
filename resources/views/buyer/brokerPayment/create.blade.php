@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ငွေပေးချေမှု ပြုလုပ်ခြင်း </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#list') }}"
                            class=" text-decoration-none">ဝယ်ယူအော်ဒါစာရင်း</a></li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('buyer-order#detail', $buyer_order_id) }}" class="text-decoration-none">
                            ဝယ်ယူအော်ဒါအသေးစိတ်
                        </a>
                    </li>

                    <li class="breadcrumb-item active" aria-current="page">
                        ငွေပေးချေမှု ပြုလုပ်ခြင်း
                    </li>
                </ol>
            </nav>
        </div>
        <hr>




        <div class="payment-section">

            <div class="row">

                <div class="col-md-7 col-lg-6 offset-md-3 offset-lg-3">

                    <div class="card payment-card">

                        <div class="card-body p-4 p-md-5">

                            <!-- Payment Header -->
                            <div class="payment-header">

                                <div class="payment-header-icon">
                                    <i class="fas fa-money-check-alt"></i>
                                </div>

                                <div class="payment-header-content">

                                    <h3>
                                        ငွေပေးချေမှု တင်သွင်းရန်
                                    </h3>

                                    <p>
                                        ငွေလွှဲမှုဆိုင်ရာ အချက်အလက်များကို ဖြည့်သွင်းပါ
                                    </p>

                                </div>

                            </div>


                            <form action="{{ route('brokerPayment#create') }}" method="POST" enctype="multipart/form-data">

                                @csrf

                                {{-- <input type="hidden" name="broker_id" value="{{ $broker_id }}"> --}}

                                <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">

                                <input type="hidden" id="broker_id" value="{{ $broker_id }}">


                                <!-- =========================================
                                     Payment Method
                                ========================================== -->

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <i class="fas fa-wallet"></i>

                                        ငွေလွဲရမည့်နည်းလမ်း

                                    </label>

                                    <select name="method_type" id="method_type" data-broker="{{ $broker_id }}"
                                        class="form-select payment-select @error('method_type') is-invalid @enderror">

                                        <option value="">
                                            ငွေလွဲရမည့်နည်းလမ်းရွေးချယ်ပါ
                                        </option>

                                        @foreach ($method_type as $item)
                                            <option value="{{ $item->method_type }}"
                                                {{ old('method_type') == $item->method_type ? 'selected' : '' }}>
                                                {{ $item->method_type }}
                                            </option>
                                        @endforeach

                                    </select>

                                    @error('method_type')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- =========================================
                                     Receiver Account Name
                                ========================================== -->

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <i class="fas fa-user-check"></i>

                                        ငွေလွဲရမည့်အကောင့်အမည်

                                    </label>

                                    <div class="payment-input-wrapper">

                                        <select id="account_name" name="broker_payment_method_id"
                                            class="form-select payment-select">

                                            <option value="">
                                                ငွေလွဲရမည့်အကောင့်အမည်ရွေးချယ်ပါ
                                            </option>

                                        </select>

                                    </div>

                                </div>


                                <!-- =========================================
                                     Receiver Account Number
                                ========================================== -->

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <i class="fas fa-credit-card"></i>

                                        ငွေလွဲရမည့်အကောင့်နံပါတ်

                                    </label>

                                    <div class="payment-input-wrapper">

                                        <input type="text" id="account_number" class="form-control payment-input"
                                            readonly placeholder="ငွေလွဲရမည့်အကောင့်နံပါတ်">

                                        <span class="payment-input-icon">
                                            <i class="fas fa-hashtag"></i>
                                        </span>

                                    </div>

                                </div>


                                <!-- =========================================
                                     Amount
                                ========================================== -->

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <i class="fas fa-coins"></i>

                                        ငွေပေးချေမည့် ပမာဏ

                                    </label>

                                    <div class="payment-input-wrapper">

                                        <input type="text" name="amount" value="{{ old('amount', $remainingAmount) }}"
                                            class="form-control payment-input @error('amount') is-invalid @enderror"
                                            id="exampleInputUsername1" placeholder="ငွေပေးချေမည့် ပမာဏ ထည့်ပါ">

                                        <span class="payment-input-icon">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </span>

                                    </div>

                                    @error('amount')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- =========================================
                                     My Account Name
                                ========================================== -->

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <i class="fas fa-user"></i>

                                        ငွေလွှဲသူ၏ အကောင့်အမည်

                                    </label>

                                    <div class="payment-input-wrapper">

                                        <input type="text" name="my_account_name" value="{{ old('my_account_name') }}"
                                            class="form-control payment-input @error('my_account_name') is-invalid @enderror"
                                            id="exampleInputUsername1" placeholder="ငွေလွှဲခဲ့သော အကောင့်အမည် ထည့်ပါ">

                                        <span class="payment-input-icon">
                                            <i class="fas fa-user-circle"></i>
                                        </span>

                                    </div>

                                    @error('my_account_name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- =========================================
                                     My Account Number
                                ========================================== -->

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <i class="fas fa-id-card"></i>

                                        ငွေလွှဲသူ၏ အကောင့်နံပါတ်

                                    </label>

                                    <div class="payment-input-wrapper">

                                        <input type="text" name="my_account_number"
                                            value="{{ old('my_account_number') }}"
                                            class="form-control payment-input @error('my_account_number') is-invalid @enderror"
                                            id="exampleInputUsername1" placeholder="ငွေလွှဲခဲ့သော အကောင့်နံပါတ် ထည့်ပါ">

                                        <span class="payment-input-icon">
                                            <i class="fas fa-credit-card"></i>
                                        </span>

                                    </div>

                                    @error('my_account_number')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- =========================================
                                     Receipt
                                ========================================== -->

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <i class="fas fa-receipt"></i>

                                        ငွေလွှဲပြေစာ (Receipt) ပုံ

                                    </label>

                                    <input type="file" name="my_receipt_image" value="{{ old('my_receipt_image') }}"
                                        class="form-control payment-file-input @error('my_receipt_image') is-invalid @enderror"
                                        id="exampleInputUsername1" placeholder="ငွေလွှဲပြေစာ (Receipt) ပုံ ထည့်ပါ">

                                    @error('my_receipt_image')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- =========================================
                                     Paid Date
                                ========================================== -->

                                <div class="payment-form-group">

                                    <label class="payment-label">

                                        <i class="fas fa-calendar-check"></i>

                                        ငွေပေးချေသည့် နေ့ရက်

                                    </label>

                                    <div class="payment-input-wrapper">

                                        <input type="date" name="paid_at" value="paid_at"
                                            class="form-control payment-input @error('paid_at') is-invalid @enderror"
                                            id="exampleInputUsername1" placeholder="ငွေပေးချေသည့် နေ့ရက်ထည့်ရန်"
                                            min="{{ \Carbon\Carbon::parse($invoice->created_at)->format('Y-m-d') }}">

                                        <span class="payment-input-icon">
                                            <i class="fas fa-calendar-alt"></i>
                                        </span>

                                    </div>

                                    @error('paid_at')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>


                                <!-- =========================================
                                     Submit
                                ========================================== -->

                                <div class="payment-submit-wrapper">

                                    <button type="submit" class="btn payment-submit-btn w-100">

                                        <i class="fas fa-paper-plane"></i>

                                        ငွေပေးချေမှု တင်သွင်းမည်

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@section('JS-content')
    <script>
        $('#method_type').change(function() {

            let method_type = $(this).val();
            let broker_id = $(this).data('broker');

            $.ajax({
                url: "{{ route('brokerPayment#accountName') }}",
                type: "GET",
                data: {
                    broker_id: broker_id,
                    method_type: method_type
                },
                success: function(response) {

                    $('#account_name').html(
                        '<option value="">ငွေလွဲရမည့်အကောင့်အမည်ရွေးချယ်ပါ</option>'
                    );

                    $.each(response, function(index, item) {

                        $('#account_name').append(
                            '<option value="' + item.id + '">' +
                            item.account_name +
                            '</option>'
                        );

                    });

                }
            });

        });

        $('#account_name').change(function() {

            let broker_payment_method_id = $(this).val();
            let broker_id = $('#broker_id').val();

            $.ajax({
                url: "{{ route('brokerPayment#accountNumber') }}",
                type: "GET",
                data: {
                    broker_id: broker_id,
                    broker_payment_method_id: broker_payment_method_id
                },
                success: function(response) {

                    $('#account_number').val(response.account_number);

                }
            });

        });
    </script>
@endsection
