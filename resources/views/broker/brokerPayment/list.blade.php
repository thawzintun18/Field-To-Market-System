@extends('broker.layout.main')

@section('content')

    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ငွေပေးချေထားမှုစာရင်း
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
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none" href="{{ route('buyerOrder#list') }}">
                            <span class="text-body fs-14 hover">
                                ဝယ်ယူအော်ဒါစာရင်း
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('buyerOrder#detail', $buyer_order_id) }}">
                            <span class="text-body fs-14 hover">
                                ဝယ်ယူအော်ဒါအသေးစိတ်
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <span class="text-secondary">
                            ငွေပေးချေထားမှုစာရင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-end align-items-center flex-wrap gap-3 p-20">
                <form action="" method="get">
                    <div class="input-group">
                        <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class=" btn bg-dark text-white"> <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="default-table-area mx-minus-1 table-to-do-list">
                <div class="table-responsive">
                    <table class="table align-middle w-100">
                        <thead>
                            <tr>
                                <th class="fw-medium" scope="col">
                                    ငွေပေးချေလိုက်သည့်နည်းလမ်း
                                </th>
                                <th class="fw-medium" scope="col">
                                    အကောင့်အမည်
                                </th>
                                <th class="fw-medium" scope="col">
                                    အကောင့်နံပါတ်
                                </th>
                                <th class="fw-medium" scope="col">
                                    ငွေပေးချေလိုက်သည့်ပမာဏ
                                </th>
                                <th class="fw-medium" scope="col">
                                    ငွေလွှဲပြေစာ
                                </th>
                                <th class="fw-medium" scope="col">
                                    ငွေပေးချေသည့် နေ့ရက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($brokerPayment->count() > 0)
                                @foreach ($brokerPayment as $item)
                                    <tr>
                                        <td class="text-body">
                                            {{ $item->method_type }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->account_name }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->account_number }}
                                        </td>
                                        <td class="text-body">
                                            {{ $item->amount }}

                                        </td>
                                        <td class="text-secondary">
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
                                    <td colspan="6" class=" text-primary text-center">ငွေပေးချေထားမှုများ မရှိသေးပါ
                                    </td>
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
