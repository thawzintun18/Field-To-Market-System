@extends('buyer.layout.main')

@section('content')

    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ငွေပေးချေမှုစာရင်း </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ငွေပေးချေမှုစာရင်း</li>
                </ol>
            </nav>
        </div>
        <hr>

        <div class="card shadow table-card">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">ဝယ်ယူအော်ဒါစာရင်း</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle text-center">

                        <thead>

                            <tr>
                                <th>Invoice No</th>
                                <th>ငွေပေးချေလိုက်သည့်နည်းလမ်း</th>
                                <th>လက်ခံသူ</th>
                                <th>လွှဲသူ</th>
                                <th>ငွေပေးချေလိုက်သည့်ပမာဏ</th>
                                <th>ငွေလွှဲပြေစာ</th>
                                <th>ငွေပေးချေသည့် နေ့ရက်</th>
                            </tr>

                        </thead>

                        <tbody>

                            @if ($brokerPayment->count() > 0)
                                @foreach ($brokerPayment as $item)
                                    <tr>
                                        <td> {{ $item->invoice_no }} </td>
                                        <td> {{ $item->method_type }} </td>
                                        <td> {{ $item->receive_acc_number }} ({{ $item->receive_acc_name }}) </td>
                                        {{-- <td> {{ $item->receive_acc_number }} </td> --}}
                                        <td> {{ $item->account_number }} ({{ $item->account_name }}) </td>
                                        {{-- <td> {{ $item->account_number }} </td> --}}
                                        <td> {{ $item->amount }} </td>
                                        <td>

                                            <img src="{{ asset('ReceiptImage/' . $item->receipt_image) }}"
                                                class="receipt_image js-payment-image" width="70" height="100"
                                                alt="Payment Receipt">

                                        </td>
                                        <td>
                                            {{ $item->paid_at }}
                                        </td>

                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7">ငွေပေးချေမှုများ မရှိသေးပါ</td>
                                </tr>
                            @endif


                        </tbody>

                    </table>

                </div>


                <div id="paymentImageModal">

                    <div class="payment-image-modal-content">

                        <button type="button" class="payment-image-close" aria-label="Close">
                            <i class="fas fa-times"></i>
                        </button>

                        <img id="paymentImagePreview" src="" alt="Payment Receipt">

                    </div>

                </div>

                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span>{{ $brokerPayment->links() }}</span>
                </div>

            </div>

        </div>
    </div>

@endsection


@section('JS-content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const paymentImages =
                document.querySelectorAll('.js-payment-image');

            const modal =
                document.getElementById('paymentImageModal');

            const previewImage =
                document.getElementById('paymentImagePreview');

            const closeButton =
                document.querySelector('.payment-image-close');


            // ==============================
            // Open Image
            // ==============================

            paymentImages.forEach(function(image) {

                image.addEventListener('click', function() {

                    previewImage.src = this.src;

                    modal.style.display = 'flex';

                });

            });


            // ==============================
            // Close Image
            // ==============================

            closeButton.addEventListener('click', function() {

                modal.style.display = 'none';

                previewImage.src = '';

            });


            // ==============================
            // Click Outside Image
            // ==============================

            modal.addEventListener('click', function(event) {

                if (event.target === modal) {

                    modal.style.display = 'none';

                    previewImage.src = '';

                }

            });


            // ==============================
            // ESC Key Close
            // ==============================

            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    modal.style.display = 'none';

                    previewImage.src = '';

                }

            });

        });
    </script>
@endsection
