@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-start my-5">
            <div class="d-flex justify-content-start">
                <h3 class=" fw-bold">အဝယ်ဒိုင်၏ ဝယ်ယူတောင်းဆိုချက်များ</h3>
            </div>
            {{-- <div class="d-flex justify-content-end mt-1">
                <a href="{{ route('farmer-crop#directPage') }}" class=" add-btn"><i
                        class=" me-2 fa-solid fa-plus"></i>စိုက်ပျိုးမှုအသစ်ထည့်ရန်</a>
            </div> --}}
        </div>

        <div class="row">

            <div class="table-section col">
                <div class="purchase-table-wrapper">
                    <table class="purchase-table">

                        <thead>
                            <tr>
                                <th class="col-owner">အဝယ်ဒိုင်ပိုင်ရှင်အမည်</th>
                                <th class="col-station">အဝယ်ဒိုင်အမည်</th>
                                <th class="col-farm">စိုက်ပျိုးမြေဧက</th>
                                <th class="col-crop">သီးနှံအမည်</th>
                                <th class="col-weight">ကမ်းလှမ်းဈေး</th>
                                <th class="col-amount">လက်ရှိသီးနှံပမာဏ</th>
                                <th class="col-payment">တောင်းခံပမာဏ</th>
                                <th class="col-date">အခြေအနေ</th>
                                <th class="col-action">လုပ်ဆောင်ချက်</th>

                            </tr>
                        </thead>

                        <tbody>

                            @if ($purchaseRequests->count() > 0)
                                @foreach ($purchaseRequests as $item)
                                    <tr>
                                        <td> {{ $item->name }} </td>
                                        <td> {{ $item->station_name }} </td>
                                        <td> {{ $item->farm_size_acre }} ဧက</td>
                                        <td> {{ $item->crop_name }} </td>
                                        <td> {{ $item->offered_price }} ကျပ် <br>
                                            <span style="font-size: 15px;">(တစ် @if ($item->unit == 'basket')
                                                    တင်း
                                                @elseif ($item->unit == 'viss')
                                                    ပိဿာ
                                                @elseif ($item->unit == 'kg')
                                                    ကီလိုဂရမ်
                                                @elseif ($item->unit == 'ton')
                                                    တန်
                                                @endif ဈေးနှုန်း)</span>
                                        </td>
                                        <td> {{ $item->total_quantity }}
                                            @if ($item->unit == 'basket')
                                                တင်း
                                            @elseif ($item->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($item->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($item->unit == 'ton')
                                                တန်
                                            @endif
                                        </td>
                                        <td> {{ $item->requested_quantity }}
                                            @if ($item->unit == 'basket')
                                                တင်း
                                            @elseif ($item->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($item->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($item->unit == 'ton')
                                                တန်
                                            @endif
                                        </td>
                                        <td>
                                            @if ($item->paymentAccount)
                                                @if ($item->status == 'PENDING')
                                                    <select
                                                        class=" form-select status-change border border-2 border-success rounded-5"
                                                        data-id="{{ $item->id }}">
                                                        <option value="PENDING"
                                                            {{ $item->status == 'PENDING' ? 'selected' : '' }}>
                                                            စောင့်ဆိုင်းနေသည်
                                                        </option>
                                                        <option value="ACCEPTED"
                                                            {{ $item->status == 'ACCEPTED' ? 'selected' : '' }}>
                                                            လက်ခံမည်</option>
                                                        <option value="REJECTED"
                                                            {{ $item->status == 'REJECTED' ? 'selected' : '' }}>
                                                            ငြင်းပယ်မည်</option>
                                                    </select>
                                                @elseif($item->status == 'ACCEPTED')
                                                    <p class=" text-success">‌၀ယ်ယူတောင်းဆိုချက်ကို လက်ခံလိုက်သည်</p>
                                                @elseif($item->status == 'REJECTED')
                                                    <p class=" text-danger">‌၀ယ်ယူတောင်းဆိုချက်ကို ငြင်းပယ်လိုက်သည်</p>
                                                @endif
                                            @else
                                                <p class=" text-primary">ငွေလက်ခံအကောင့်များကို <br> အရင်ထည့်ပါ</p>
                                            @endif

                                        </td>
                                        <td>
                                            <a href="{{ route('purchase_request#detail', $item->id) }}"
                                                class=" mx-1 btn btn-outline-primary"><i
                                                    class="fa-solid fa-eye fs-md-5 fs-4"></i></a>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class=" text-primary text-center">အဝယ်ဒိုင်၏ ဝယ်ယူတောင်းဆိုချက်များ
                                        မရှိသေးပါ
                                    </td>
                                </tr>
                            @endif

                        </tbody>

                    </table>
                </div>
            </div>
        </div>
        <div class="row mt-2">
            <div class="col-3 offset-9">
                <span>{{ $purchaseRequests->links() }}</span>
            </div>
        </div>
    </div>
@endsection

@section('JS-content')
    <script>
        $(document).ready(function() {

            $('.status-change').on('change', function() {

                let status = $(this).val();
                let id = $(this).data('id');

                $.ajax({
                    url: "{{ route('purchase_request#select') }}",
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
