@extends('broker.layout.main')

@section('content')
    <div class="container">

        <div class="row">

            <!-- Left Side -->
            <div class="col-lg-8 mb-4">
                <div class="card shadow border-0 rounded-4 h-100">
                    <div class="card-header bg-primary text-white rounded-top-4">
                        <h4 class="mb-0">
                            <i class="ri-wallet-3-line me-2"></i>
                            ငွေပေးချေမှု အခြေအနေ
                        </h4>
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <span class="fw-semibold">စုစုပေါင်းပေးချေရမည့်ငွေ</span>
                            <span class="fw-bold fs-5 text-primary">
                                {{ number_format($purchase->total_amount) }} ကျပ်
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <span class="fw-semibold">ပေးချေပြီးသောငွေ</span>
                            <span class="fw-bold fs-5 text-success">
                                {{ number_format($paidAmount) }} ကျပ်
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-3 border-bottom">
                            <span class="fw-semibold">ကျန်ရှိသောငွေ</span>
                            <span class="fw-bold fs-5 text-danger">
                                {{ number_format($remainingAmount) }} ကျပ်
                            </span>
                        </div>

                        <div class="d-flex justify-content-between align-items-center py-3">
                            <span class="fw-semibold">ငွေပေးချေမှု အခြေအနေ</span>

                            @if ($remainingAmount == 0)
                                <span class="badge bg-success fs-6 px-3 py-2">
                                    ✔ ပေးချေပြီး
                                </span>
                            @else
                                <span class="badge bg-warning text-dark fs-6 px-3 py-2">
                                    ⏳ ပေးချေရန်ကျန်ရှိ
                                </span>
                            @endif
                        </div>

                    </div>
                </div>
            </div>

            <!-- Right Side -->
            <div class="col-lg-4">
                <div class="card shadow border-0 rounded-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">လုပ်ဆောင်ရန်</h5>
                    </div>

                    <div class="card-body">

                        @if ($remainingAmount > 0)
                            <a href="{{ route('purchasePayment#directPage', $purchase->id) }}"
                                class="btn btn-primary w-100 mb-3">
                                <i class="ri-bank-card-line me-2"></i>
                                ဆက်လက်ပေးချေမည်
                            </a>
                        @else
                            <button class="btn btn-success w-100 mb-3" disabled>
                                <i class="ri-checkbox-circle-line me-2"></i>
                                ငွေပေးချေမှု ပြီးဆုံးပါပြီ
                            </button>
                        @endif

                        {{-- <a href="{{ url()->previous() }}" class="btn btn-outline-info w-100 mb-3">
                            <i class="ri-pie-chart-box-line me-2"></i>
                            မှတ်တမ်း
                        </a> --}}

                        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary w-100 mb-3">
                            <i class="ri-arrow-left-line me-2"></i>
                            နောက်သို့
                        </a>

                    </div>
                </div>
            </div>
        </div>


        <div class="card shadow border-0 rounded-4 mt-4">
            <div class="card-header bg-light d-flex justify-content-between align-items-center mt-2">
                <h5 class="mb-0">
                    <i class="ri-history-line me-2"></i>
                    ငွေပေးချေမှုမှတ်တမ်း
                </h5>

                <span class="badge bg-primary">
                    {{ $paymentHistory->count() }} ကြိမ်
                </span>
            </div>

            <div class="card-body">

                @if ($paymentHistory->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">

                            <thead class="table-light">
                                <tr>
                                    <th></th>
                                    <th>ရက်စွဲ</th>
                                    <th>ငွေပေးချေမှုစနစ်</th>
                                    <th>အကောင့်အမည်</th>
                                    <th>ပေးချေငွေ</th>
                                    <th>အခြေအနေ</th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach ($paymentHistory as $history)
                                    <tr>

                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $history->created_at->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            {{ $history->account_number }} ({{ $history->method_type }})
                                        </td>

                                        <td>
                                            {{ $history->account_name }}
                                        </td>

                                        <td class="fw-bold text-success">
                                            {{ number_format($history->paid_amount) }} ကျပ်
                                        </td>

                                        <td>
                                            <span class="badge bg-success">
                                                အောင်မြင်
                                            </span>
                                        </td>

                                    </tr>
                                @endforeach

                            </tbody>

                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="ri-file-list-3-line fs-1 text-secondary"></i>

                        <h5 class="mt-3">
                            ငွေပေးချေမှုမှတ်တမ်း မရှိသေးပါ
                        </h5>

                        <p class="text-muted">
                            ပထမဆုံး ငွေပေးချေမှုကို စတင်ပြုလုပ်နိုင်ပါသည်။
                        </p>
                    </div>
                @endif

            </div>
        </div>

    </div>
@endsection
