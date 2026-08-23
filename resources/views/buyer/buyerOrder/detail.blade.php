@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ဝယ်ယူအော်ဒါအသေးစိတ် </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#list') }}"
                            class=" text-decoration-none">ဝယ်ယူအော်ဒါစာရင်း</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ဝယ်ယူအော်ဒါအသေးစိတ်</li>
                </ol>
            </nav>
        </div>
        <hr>

        {{-- <div class="card shadow table-card">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">ဝယ်ယူအော်ဒါအသေးစိတ်</h4>
            </div>

            <div class="card-body">

                <div class="row">
                    <div class="col-md-6">
                        <div class="row mt-2">
                            <div class="col-md-5">
                                <p class=" text-center">အော်ဒါတင်လိုက်သော <br> အ၀ယ်ဒိုင်အမည်</p>
                            </div>
                            <div class="col-md-7">
                                <p class=" text-center">အ၀ယ်ဒိုင်အမည်</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-2">
                            <div class="col-md-5">
                                <p class=" text-center">သီးနှံအမျိုးအစား</p>
                            </div>
                            <div class="col-md-7">
                                <p class=" text-center">အ၀ယ်ဒိုင်အမည်</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-2">
                            <div class="col-md-5">
                                <p class=" text-center">လိုအပ်သော အရည်အသွေး</p>
                            </div>
                            <div class="col-md-7">
                                <p class=" text-center">အ၀ယ်ဒိုင်အမည်</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-2">
                            <div class="col-md-5">
                                <p class=" text-center">လိုအပ်သော ပမာဏ</p>
                            </div>
                            <div class="col-md-7">
                                <p class=" text-center">အ၀ယ်ဒိုင်အမည်</p>
                            </div>
                        </div>
                        <hr>
                    </div>
                    <div class="col-md-6">
                        <div class="row mt-2">
                            <div class="col-md-5">
                                <p class=" text-center">မျှော်မှန်းဈေးနှုန်း</p>
                            </div>
                            <div class="col-md-7">
                                <p class=" text-center">အ၀ယ်ဒိုင်အမည်</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-2">
                            <div class="col-md-5">
                                <p class=" text-center">ပိုဆောင်ရမည့်မြို့</p>
                            </div>
                            <div class="col-md-7">
                                <p class=" text-center">အ၀ယ်ဒိုင်အမည်</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-2">
                            <div class="col-md-5">
                                <p class=" text-center">ပို့ဆောင်ရမည့် နေရာ</p>
                            </div>
                            <div class="col-md-7">
                                <p class=" text-center">အ၀ယ်ဒိုင်အမည်</p>
                            </div>
                        </div>
                        <hr>
                    </div>

                </div>

            </div>

        </div> --}}

        <div class="card shadow border-0 rounded-4">

            <div class="card-header bg-primary text-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="ri-file-list-3-line me-2"></i>
                        ဝယ်ယူအော်ဒါအသေးစိတ်
                    </h4>
                </div>
            </div>

            <div class="card-body">

                <div class="row">

                    <!-- Left -->
                    <div class="col-lg-6">

                        <table class="table table-borderless align-middle">
                            <tbody>

                                <tr>
                                    <th width="45%" class="text-muted">
                                        အ၀ယ်ဒိုင်အမည်
                                    </th>
                                    <td class="fw-semibold">
                                        {{ $buyerOrders[0]->station_name }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">
                                        သီးနှံအမျိုးအစား
                                    </th>
                                    <td class="fw-semibold">
                                        {{ $buyerOrders[0]->crop_name }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">
                                        အရည်အသွေး
                                    </th>
                                    <td>
                                        Grade{{ $buyerOrders[0]->quality_requirement }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">
                                        လိုအပ်သောပမာဏ
                                    </th>
                                    <td>
                                        {{ $buyerOrders[0]->quantity_required }}
                                        @if ($buyerOrders[0]->unit == 'basket')
                                            တင်း
                                        @elseif ($buyerOrders[0]->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($buyerOrders[0]->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($buyerOrders[0]->unit == 'ton')
                                            တန်
                                        @endif
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">
                                        မျှော်မှန်းဈေးနှုန်း
                                    </th>
                                    <td class="text-success fw-bold">
                                        {{ $buyerOrders[0]->expected_price_range }} MMK /
                                        @if ($buyerOrders[0]->unit == 'basket')
                                            တင်း
                                        @elseif ($buyerOrders[0]->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($buyerOrders[0]->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($buyerOrders[0]->unit == 'ton')
                                            တန်
                                        @endif
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                    </div>

                    <!-- Right -->
                    <div class="col-lg-6">

                        <table class="table table-borderless align-middle">
                            <tbody>

                                <tr>
                                    <th width="45%" class="text-muted">
                                        ပို့ဆောင်ရမည့်မြို့
                                    </th>
                                    <td>
                                        {{ $buyerOrders[0]->delivery_city }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">
                                        ပို့ဆောင်ရမည့်လိပ်စာ
                                    </th>
                                    <td>
                                        {{ $buyerOrders[0]->delivery_location }}
                                    </td>
                                </tr>

                                {{-- <tr>
                                    <th class="text-muted">
                                        အော်ဒါတင်သည့်နေ့
                                    </th>
                                    <td>
                                        {{ $buyerOrders[0]->created_at }}
                                    </td>
                                </tr> --}}

                                <tr>
                                    <th class="text-muted">
                                        လိုအပ်သည့်နေ့
                                    </th>
                                    <td>
                                        {{ $buyerOrders[0]->needed_by_date }}
                                    </td>
                                </tr>

                                <tr>
                                    <th class="text-muted">
                                        အခြေအနေ
                                    </th>
                                    <td>
                                        <span class="badge bg-warning">
                                            @if ($buyerOrders[0]->status == 'pending')
                                                စောင့်ဆိုင်းနေသည်
                                            @elseif($buyerOrders[0]->status == 'processing')
                                                စတင်လုပ်ဆောင်နေသည်
                                            @elseif($buyerOrders[0]->status == 'partial')
                                                တချို့ပဲရသေးသည်
                                            @elseif($buyerOrders[0]->status == 'fulfilled')
                                                အပြည့်ရပြီ
                                            @elseif($buyerOrders[0]->status == 'cancelled')
                                                ပယ်ဖျက်လိုက်သည်
                                            @endif
                                        </span>
                                    </td>
                                </tr>

                            </tbody>
                        </table>

                    </div>

                </div>
            </div>
        </div>

        <div class="invoice-box">

            @if ($invoice->isEmpty())
                <div class="d-flex justify-content-center">
                    <p>အဝယ်ဒိုင်မှ ငွေတောင်းခံလွှာ မတင်သွင်းရသေးပါ။</p>
                </div>
            @else
                <div class="d-flex justify-content-between align-items-center flex-wrap">

                    <div>

                        <h2 class="invoice-title text-success">
                            ငွေတောင်းခံလွှာ
                        </h2>

                        <div class="company-name">
                            Field To Market System
                        </div>

                        <small class="text-muted">
                            Agricultural Procurement & Supply Chain
                        </small>

                    </div>

                    <div class="text-end">

                        <h6>
                            Invoice No :
                            <strong>{{ $invoice[0]->invoice_no }}</strong>
                        </h6>

                        <h6>
                            Date :
                            <strong>{{ $invoice[0]->issued_at }}</strong>
                        </h6>

                    </div>

                </div>

                <hr>

                <div class="row mb-4">

                    <div class="col-md-6 mb-3">

                        <h6 class="fw-bold">
                            ဝယ်ယူသူ
                        </h6>

                        <p class="mb-1">
                            {{ $buyerOrders[0]->business_name }}
                        </p>

                        <p class="mb-0">
                            {{ $buyerOrders[0]->buyer_township }}
                        </p>

                    </div>

                    <div class="col-md-6 text-md-end">

                        <h6 class="fw-bold">
                            အဝယ်ဒိုင်
                        </h6>

                        <p class="mb-1">
                            {{ $buyerOrders[0]->station_name }}
                        </p>

                        <p class="mb-0">
                            {{ $buyerOrders[0]->buying_station_township }}
                        </p>

                    </div>

                </div>

                <div class="table-responsive">

                    <table class=" table invoice-table table-bordered">

                        <thead>

                            <tr>

                                <th>အဝယ်ဒိုင်အမည်</th>

                                <th>သီးနှံ</th>

                                <th>အရည်အသွေး</th>

                                <th>လိုအပ်သေးပမာဏ</th>

                                <th>တစ်ယူနစ်ဈေးနှုန်း</th>

                                <th>စုစုပေါင်း</th>

                            </tr>

                        </thead>

                        <tbody>

                            <tr>

                                <td>{{ $buyerOrders[0]->station_name }}</td>

                                <td>{{ $buyerOrders[0]->crop_name }}</td>

                                <td>Grade{{ $buyerOrders[0]->quality_requirement }}</td>

                                <td class="text-end">
                                    {{ $buyerOrders[0]->quantity_required }}
                                    @if ($buyerOrders[0]->unit == 'basket')
                                        တင်း
                                    @elseif ($buyerOrders[0]->unit == 'viss')
                                        ပိဿာ
                                    @elseif ($buyerOrders[0]->unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($buyerOrders[0]->unit == 'ton')
                                        တန်
                                    @endif
                                </td>

                                <td class="text-end">
                                    {{ $invoice[0]->unit_price }} ကျပ်
                                </td>

                                <td class="text-end fw-bold">
                                    {{ $invoice[0]->total_amount }} ကျပ်
                                </td>

                            </tr>

                        </tbody>

                    </table>

                </div>

                <div class="row justify-content-end">

                    <div class="col-md-5">

                        <div class="total-box">

                            <table class="table table-borderless mb-0">

                                <tr>

                                    <td>
                                        တစ်ယူနစ်ဈေးနှုန်း
                                    </td>

                                    <td class="text-end">
                                        {{ $invoice[0]->unit_price }} ကျပ်
                                    </td>

                                </tr>

                                <tr>

                                    <td>
                                        အရေအတွက်
                                    </td>

                                    <td class="text-end">
                                        {{ $buyerOrders[0]->quantity_required }}
                                        @if ($buyerOrders[0]->unit == 'basket')
                                            တင်း
                                        @elseif ($buyerOrders[0]->unit == 'viss')
                                            ပိဿာ
                                        @elseif ($buyerOrders[0]->unit == 'kg')
                                            ကီလိုဂရမ်
                                        @elseif ($buyerOrders[0]->unit == 'ton')
                                            တန်
                                        @endif
                                    </td>

                                </tr>

                                <tr class="border-top">

                                    <td class="fw-bold fs-5">
                                        စုစုပေါင်း
                                    </td>

                                    <td class="text-end fw-bold fs-5 text-success">
                                        {{ $invoice[0]->total_amount }} ကျပ်
                                    </td>

                                </tr>

                            </table>

                        </div>

                    </div>

                </div>

                <div class="text-center mt-5">

                    @if ($paidAmount == 0)
                        <div class="alert alert-warning">
                            <strong>ငွေပေးချေမှု မပြုလုပ်ရသေးပါ။</strong><br>
                            ငွေတောင်းခံလွှာအတွက် တစ်စိတ်တစ်ပိုင်း သို့မဟုတ် အပြည့်အဝ ငွေပေးချေနိုင်ပါသည်။<br>
                            ငွေပေးချေမှုပြုလုပ်ပြီးမှ အော်ဒါကို စတင်ပို့ဆောင်ပါမည်။
                        </div>

                        <a href="{{ route('brokerPayment#directPage', [$buyerOrders[0]->broker_id, $buyerOrders[0]->id]) }}"
                            class="btn btn-success btn-print">

                            ငွေပေးချေမည်

                        </a>
                    @elseif ($paidAmount >= $totalAmount)
                        <div class="alert alert-success">
                            <strong>ငွေပေးချေမှုပြီးဆုံးပါပြီ။</strong><br>
                            ငွေတောင်းခံလွှာအတွက် ငွေအပြည့်အဝ ပေးချေပြီးဖြစ်ပါသည်။
                        </div>
                    @else
                        <div class="alert alert-info">
                            <strong>တစ်စိတ်တစ်ပိုင်း ငွေပေးချေပြီးဖြစ်ပါသည်။</strong><br>

                            ပေးချေပြီးငွေ -
                            <strong>{{ $totalAmountMy }}</strong> ကျပ်<br>

                            ကျန်ရှိငွေ -
                            <strong>{{ $remainingAmountMy }}</strong> ကျပ်<br>

                            ကျန်ရှိသောငွေကို ဆက်လက်ပေးချေနိုင်ပါသည်။
                        </div>

                        <a href="{{ route('brokerPayment#directPage', [$buyerOrders[0]->broker_id, $buyerOrders[0]->id]) }}"
                            class="btn btn-success btn-print">

                            ငွေပေးချေမည်

                        </a>
                    @endif



                </div>
            @endif

        </div>
    </div>
@endsection
