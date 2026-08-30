@extends('admin.layout.main')
@section('css')
    <style>
        .primary-action {
            color: #ffffff;

            background: linear-gradient(135deg,
                    #315c72,
                    #3a8f8c);

            box-shadow:
                0 5px 15px rgba(49, 92, 114, 0.16);
        }

        .primary-action:hover {
            color: #ffffff;

            transform: translateY(-2px);

            box-shadow:
                0 8px 20px rgba(49, 92, 114, 0.22);
        }
    </style>
@endsection
@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">အ၀ယ်ဒိုင်စာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item" aria-current="page">အ၀ယ်ဒိုင်စာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="broker-account-section"> {{-- ============================ PAGE HEADER ============================= --}} <div class="broker-page-header">
                <h4> <i class="ti ti-building-store me-2 text-primary"></i> Broker Account List </h4>
                <p> ဝယ်ယူရေးဒိုင်များ၏ Account များကို
                    စီမံကြည့်ရှုနိုင်ပါသည်။ </p>
            </div> {{-- ============================ BROKER CARDS ============================= --}} <div class="row g-4">
                @forelse ($accountList as $item)
                    <div class="col-12 col-md-6 col-xl-4 broker-col">
                        <div class="broker-account-card"> {{-- ============================ CARD HEADER ============================= --}} <div class="broker-card-header">
                                <div class="broker-icon"> <i class="ti ti-building-store"></i> </div>
                                <h5 class="broker-station-name"> {{ $item->station_name ?? 'ဝယ်ယူရေးဒိုင်' }} </h5>
                                <div class="broker-license"> <i class="ti ti-id me-1"></i> License No :
                                    {{ $item->license_no ?? '-' }} </div>
                            </div> {{-- ============================ CARD BODY ============================= --}} <div class="broker-card-body"> {{-- Owner Name --}} <div
                                    class="broker-info">
                                    <div class="broker-info-icon"> <i class="ti ti-user"></i> </div>
                                    <div>
                                        <div class="broker-info-label"> ပိုင်ရှင်အမည် </div>
                                        <div class="broker-info-value"> {{ $item->name ?? '-' }} </div>
                                    </div>
                                </div> {{-- Email --}} <div class="broker-info">
                                    <div class="broker-info-icon"> <i class="ti ti-mail"></i> </div>
                                    <div>
                                        <div class="broker-info-label"> Email </div>
                                        <div class="broker-info-value"> {{ $item->email ?? '-' }} </div>
                                    </div>
                                </div> {{-- Phone --}} <div class="broker-info">
                                    <div class="broker-info-icon"> <i class="ti ti-phone"></i> </div>
                                    <div>
                                        <div class="broker-info-label"> ဖုန်းနံပါတ် </div>
                                        <div class="broker-info-value"> {{ $item->phone == '' ? 'မရှိပါ' : $item->phone }}
                                        </div>
                                    </div>
                                </div> {{-- ============================ STATUS SELECT ============================= --}} @php $statusMap = [ 'pending' => 'စောင့်ဆိုင်းနေသည်', 'active' => 'အသုံးပြုနေသည်', 'suspended' => 'ယာယီရပ်ဆိုင်းထားသည်', 'rejected' => 'ပယ်ချထားသည်', 'closed' => 'ပိတ်ထားသည်', ]; @endphp <div class="broker-status-box">
                                    <div class="broker-status-label"> <i class="ti ti-shield-check"></i> Account Status
                                    </div>
                                    <select
                                        class="form-select status-change broker-status-select status-{{ strtolower($item->status) }}"
                                        data-id="{{ $item->station_id ?? '' }}">
                                        <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>
                                            စောင့်ဆိုင်းနေသည် </option>
                                        <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}>
                                            အသုံးပြုနေသည်
                                        </option>
                                        <option value="suspended" {{ $item->status == 'suspended' ? 'selected' : '' }}>
                                            ယာယီရပ်ဆိုင်းထားသည် </option>
                                        <option value="rejected" {{ $item->status == 'rejected' ? 'selected' : '' }}>
                                            ပယ်ချထားသည် </option>
                                        <option value="closed" {{ $item->status == 'closed' ? 'selected' : '' }}>
                                            ပိတ်ထားသည် </option>
                                    </select>
                                </div> {{-- ============================ ACTION BUTTONS ============================= --}}
                                <div class="broker-actions">

                                    {{-- Account Detail --}}
                                    <a href="{{ route('broker#accountDetail', $item->owner_user_id) }}"
                                        class="broker-action-btn broker-detail-btn">
                                        <i class="ti ti-eye"></i>
                                        <span>အကောင့်အသေးစိတ်</span>
                                    </a>

                                    {{-- Purchase Request --}}
                                    <a href="{{ route('broker#purchaseRequestList', [$item->owner_user_id, $item->station_id]) }}"
                                        class="broker-action-btn broker-request-btn">
                                        <i class="ti ti-file-invoice"></i>
                                        <span>ဝယ်ယူရန်တောင်းဆိုချက်</span>
                                    </a>

                                    {{-- Payment Account --}}
                                    <a href="{{ route('broker#paymentMethod', $item->owner_user_id) }}"
                                        class="broker-action-btn broker-payment-btn">
                                        <i class="ti ti-wallet"></i>
                                        <span>ငွေလက်ခံအကောင့်</span>
                                    </a>

                                </div>

                                <div class="broker-actions">
                                    <a href="{{ route('admin#brokerShipmentList', [
                                                    'user_id' => $item->owner_user_id,
                                                    'broker_id' => $item->station_id
                                                ]) }}"
                                        class="broker-action-btn primary-action">
                                        <i class="ti ti-truck"></i>
                                        <span>ကုမ္ပဏီထံသို့ပို့ဆောင်မှုမှတ်တမ်းများ</span>
                                    </a>
                                </div>


                            </div>
                        </div>
                </div> @empty {{-- ============================ EMPTY STATE ============================= --}} <div class="col-12">
                        <div class="broker-empty">
                            <div class="broker-empty-icon"> <i class="ti ti-building-store"></i> </div>
                            <h5> ပွဲစားအကောင့်များ မရှိသေးပါ </h5>
                            <p> လက်ရှိတွင် ဝယ်ယူရေးဒိုင် အကောင့်များ မရှိသေးပါ။ </p>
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
                    url: "{{ route('broker#select') }}",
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
