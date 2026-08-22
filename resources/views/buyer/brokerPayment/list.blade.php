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
                                                class="receipt_image" width="200px" height="300px" alt="">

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

                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span>{{ $brokerPayment->links() }}</span>
                </div>

            </div>

        </div>
    </div>

@endsection
