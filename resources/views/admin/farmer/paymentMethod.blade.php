@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ငွေလက်ခံအကောင့်စာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#farmList', $user_id) }}">စိုက်ခင်းမြေစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">ငွေလက်ခံအကောင့်စာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="crop-nav-wrapper">

            <div class="row g-4">
                @forelse ($paymentMethod as $item)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="payment-account-card"> {{-- Decorative Circle --}} <div
                                class="payment-decoration payment-decoration-one"></div>
                            <div class="payment-decoration payment-decoration-two"></div> {{-- ========================= Card Header ========================== --}} <div
                                class="payment-card-header">
                                <div class="payment-method-icon"> <i class="ti ti-wallet"></i> </div>
                                <div class="payment-title">
                                    <h5> {{ $item->method_type }} </h5> <span> ငွေလက်ခံအကောင့် </span>
                                </div>
                            </div> {{-- ========================= Account Owner ========================== --}} <div class="account-owner">
                                <div class="owner-icon"> <i class="ti ti-user"></i> </div>
                                <div> <span> အကောင့်ပိုင်ရှင် </span> <strong> {{ $item->name }} </strong> </div>
                            </div> {{-- ========================= Account Name ========================== --}} <div class="account-detail"> <span class="detail-label">
                                    အကောင့်အမည် </span> <strong> {{ $item->account_name }} </strong> </div>
                            {{-- ========================= Account Number ========================== --}} <div class="account-number-box">
                                <div class="account-number-label"> <span> အကောင့်နံပါတ် </span> <i
                                        class="ti ti-credit-card"></i> </div>
                                <div class="account-number"> {{ $item->account_number }} </div>
                            </div> {{-- ========================= Status ========================== --}} <div class="status-section"> <label class="status-label"> အခြေအနေ
                                </label>
                                <select class="form-select status-change payment-status-select"
                                    data-id="{{ $item->farmerPaymentMethodId ?? '' }}">
                                    <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>
                                        စောင့်ဆိုင်းနေသည် </option>
                                    <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}> အသုံးပြုနေသည်
                                    </option>
                                    <option value="inactive" {{ $item->status == 'inactive' ? 'selected' : '' }}>
                                        အသုံးမပြုပါ </option>
                                    <option value="rejected" {{ $item->status == 'rejected' ? 'selected' : '' }}>
                                        ငြင်းပယ်ထားသည် </option>
                                </select>
                            </div> {{-- ========================= Status Badge ========================== --}} <div class="current-status">
                                @if ($item->status == 'pending')
                                    <span class="status-badge pending"> <i class="ti ti-clock"></i> စောင့်ဆိုင်းနေသည်
                                    </span>
                                @elseif ($item->status == 'active')
                                    <span class="status-badge active"> <i class="ti ti-circle-check"></i> အသုံးပြုနေသည်
                                    </span>
                                @elseif ($item->status == 'inactive')
                                    <span class="status-badge inactive"> <i class="ti ti-circle-x"></i> အသုံးမပြုပါ </span>
                                @elseif ($item->status == 'rejected')
                                    <span class="status-badge rejected"> <i class="ti ti-ban"></i> ငြင်းပယ်ထားသည် </span>
                                @endif
                            </div>
                        </div>
                </div> @empty {{-- ========================= Empty State ========================== --}} <div class="col-12">
                        <div class="payment-empty-state">
                            <div class="empty-payment-icon"> <i class="ti ti-wallet-off"></i> </div>
                            <h5> ငွေလက်ခံအကောင့် မရှိသေးပါ </h5>
                            <p> ဤတောင်သူအတွက် ငွေလက်ခံမည့်အကောင့် ထည့်သွင်းထားခြင်း မရှိသေးပါ။ </p>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </div>
@endsection

@section('Select_JS')
    <script>
        $(document).ready(function() {

            $('.status-change').on('change', function() {

                let status = $(this).val();
                let id = $(this).data('id');

                $.ajax({
                    url: "{{ route('farmer#select') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id,
                        status: status
                    },
                    success: function(response) {

                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'အောင်မြင်ပါသည်',
                                text: response.message
                            }).then(() => {
                                location.reload();
                            });
                        }

                    },
                    error: function(xhr) {
                        alert('Something went wrong');
                    }
                });

            });

        });
    </script>
@endsection
