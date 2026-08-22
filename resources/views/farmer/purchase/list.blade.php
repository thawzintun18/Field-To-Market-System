@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-start my-5">
            <div class="d-flex justify-content-start">
                <h3 class=" fw-bold">ရောင်းချပြီးသောသီးနှံစာရင်း</h3>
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
                                <th class="col-crop">ရောင်းလိုက်သောသီးနှံအမည်</th>
                                <th class="col-weight">ရောင်းချအလေးချိန်</th>
                                <th class="col-amount">စုစုပေါင်းရရှိငွေ</th>
                                <th class="col-payment">ငွေပေးချေမှုအခြေအနေ</th>
                                <th class="col-date">ရောင်းချသည့်ရက်စွဲ</th>
                                <th class="col-action">လုပ်ဆောင်ချက်</th>
                            </tr>
                        </thead>

                        <tbody>

                            @if ($purchase->count() > 0)
                                @foreach ($purchase as $item)
                                    <tr>

                                        <td>
                                            {{ $item->name }}
                                        </td>

                                        <td>
                                            {{ $item->station_name }}
                                        </td>

                                        <td>
                                            {{ $item->farm_size_acre }} ဧက
                                        </td>

                                        <td>
                                            {{ $item->crop_name }}
                                        </td>

                                        <td>
                                            {{ $item->total_gross_weight }}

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
                                            <span class="amount-text">
                                                {{ $item->total_amount }} ကျပ်
                                            </span>
                                        </td>

                                        <td>

                                            @if ($item->remaining_amount == '၀')
                                                <span class="badge bg-success">
                                                    ပေးချေပြီး
                                                </span>
                                            @elseif ($item->paid_amount != '၀')
                                                <span class="badge bg-warning text-dark">
                                                    တစ်စိတ်တစ်ပိုင်း
                                                </span>

                                                <div class="payment-small-text">
                                                    {{ $item->paid_amount }}
                                                    /
                                                    {{ $item->total_amount }}
                                                    ကျပ်
                                                </div>
                                            @else
                                                <span class="badge bg-danger">
                                                    မပေးချေရသေး
                                                </span>
                                            @endif

                                        </td>

                                        <td>
                                            {{ $item->purchased_at }}
                                        </td>

                                        <td>

                                            <div class="action-buttons">

                                                <a href="{{ route('farmer-purchase#detail', $item->purchase_id) }}"
                                                    class="btn btn-outline-primary action-btn">

                                                    <i class="fa-solid fa-eye"></i>

                                                </a>

                                                @if ($item->payment_status != 'unpaid')
                                                    <a href="{{ route('farmer-parchase#viewTransation', $item->purchase_id) }}"
                                                        class="transaction-link">

                                                        ငွေပေးချေထားမှုများကို
                                                        <br>
                                                        ကြည့်ရန်

                                                    </a>
                                                @endif

                                            </div>

                                        </td>

                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="9" class="empty-data">
                                        ရောင်းချပြီးသောသီးနှံစာရင်း မရှိသေးပါ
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
                <span>{{ $purchase->links() }}</span>
            </div>
        </div>
    </div>
@endsection
