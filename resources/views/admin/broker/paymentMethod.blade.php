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
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">ငွေလက်ခံအကောင့်စာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="payment-account-section">
             {{-- ============================ PAYMENT ACCOUNT CARDS 1 ROW = 3 COLUMNS ============================= --}} <div class="row g-4">
                @forelse ($brokerPayment as $item)
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="payment-account-card"> {{-- ============================ CARD TOP ============================= --}} <div class="payment-card-top">
                                <div class="payment-method-icon">
                                    @if (strtolower($item->method_type) == 'bank')
                                        <i class="ti ti-building-bank"></i>
                                    @elseif (strtolower($item->method_type) == 'wallet')
                                        <i class="ti ti-device-mobile"></i>
                                    @else
                                        <i class="ti ti-wallet"></i>
                                        @endif
                                </div>
                                <div class="payment-method-info">
                                    <div class="payment-method-type"> {{ $item->method_type ?? 'ငွေပေးချေမှုနည်းလမ်း' }}
                                    </div>
                                    <div class="payment-station-name"> <i class="ti ti-building-store me-1"></i>
                                        {{ $item->station_name ?? 'အဝယ်ဒိုင်' }} </div>
                                </div> {{-- Status Badge --}} @if ($item->status == 'active')
                                    <span class="payment-status-badge payment-status-active"> <i
                                            class="ti ti-circle-check"></i> အသုံးပြုနေသည် </span>
                                @elseif ($item->status == 'pending')
                                    <span class="payment-status-badge payment-status-pending"> <i class="ti ti-clock"></i>
                                        စောင့်ဆိုင်းနေသည် </span>
                                @elseif ($item->status == 'rejected')
                                    <span class="payment-status-badge payment-status-rejected"> <i
                                            class="ti ti-circle-x"></i> ငြင်းပယ်ထားသည် </span>
                                @else
                                    <span class="payment-status-badge payment-status-inactive"> <i
                                            class="ti ti-player-pause"></i> အသုံးမပြုပါ </span>
                                @endif
                            </div> {{-- ============================ ACCOUNT DISPLAY ============================= --}} <div class="account-display">
                                <div class="account-label"> ACCOUNT NUMBER </div>
                                <div class="account-number"> {{ $item->account_number ?? '-' }} </div>
                                <div class="account-owner"> <i class="ti ti-user me-1"></i> <strong>
                                        {{ $item->account_name ?? '-' }} </strong> </div>
                            </div> {{-- ============================ CARD BODY ============================= --}} <div class="payment-card-body"> {{-- Account Name --}} <div
                                    class="payment-info-row">
                                    <div class="payment-info-icon"> <i class="ti ti-user"></i> </div>
                                    <div>
                                        <div class="payment-info-label"> အကောင့်အမည် </div>
                                        <div class="payment-info-value"> {{ $item->account_name ?? '-' }} </div>
                                    </div>
                                </div> {{-- Method Type --}} <div class="payment-info-row">
                                    <div class="payment-info-icon"> <i class="ti ti-credit-card"></i> </div>
                                    <div>
                                        <div class="payment-info-label"> ငွေလက်ခံနည်းလမ်း </div>
                                        <div class="payment-info-value"> {{ $item->method_type ?? '-' }} </div>
                                    </div>
                                </div> {{-- ============================ STATUS SELECT ============================= --}} <div class="payment-status-wrapper">
                                    <div class="payment-status-title"> <i class="ti ti-shield-check"></i> Account Status
                                    </div> <select class="form-select status-change payment-status-select"
                                        data-id="{{ $item->id ?? '' }}">
                                        <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>
                                            စောင့်ဆိုင်းနေသည် </option>
                                        <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}>
                                            အသုံးပြုနေသည် </option>
                                        <option value="inactive" {{ $item->status == 'inactive' ? 'selected' : '' }}>
                                            အသုံးမပြုပါ </option>
                                        <option value="rejected" {{ $item->status == 'rejected' ? 'selected' : '' }}>
                                            ငြင်းပယ်ထားသည် </option>
                                    </select>
                                </div>
                            </div>
                        </div>
                </div> @empty {{-- ============================ EMPTY STATE ============================= --}} <div class="col-12">
                        <div class="payment-empty">
                            <div class="payment-empty-icon"> <i class="ti ti-wallet-off"></i> </div>
                            <h5> ငွေလက်ခံအကောင့် မရှိသေးပါ </h5>
                            <p> လက်ရှိတွင် အဝယ်ဒိုင်၏ ငွေလက်ခံအကောင့် အချက်အလက် မရှိသေးပါ။ </p>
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
                    url: "{{ route('broker#paymentSelect') }}",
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
