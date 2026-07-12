@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">အဝယ်ဒိုင်၏ ဝယ်ယူတောင်းဆိုမှု အသေးစိတ်အချက်အလက်များ</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer_purchase_request#list') }}">အဝယ်ဒိုင်၏ ဝယ်ယူတောင်းဆိုမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('purchase_request#detail', $purchaseRequests[0]->id) }}">အဝယ်ဒိုင်၏ ဝယ်ယူတောင်းဆိုမှု
                        အသေးစိတ်ကြည့်ရှုရန်</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer_purchase_request#list') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col-md-10 offset-md-1">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-7">
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <div class="row my-3">
                                            <div class="col-md-5">
                                                <h5 class=" text-md-start text-center">အဝယ်ဒိုင်ပိုင်ရှင်အမည်-</h5>
                                            </div>
                                            <div class="col-md-7">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $purchaseRequests[0]->name }}
                                                </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row my-3">
                                            <div class="col-md-5">
                                                <h5 class=" text-md-start text-center">အဝယ်ဒိုင်အမည်-</h5>
                                            </div>
                                            <div class="col-md-7">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $purchaseRequests[0]->station_name }}
                                                </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row my-4">
                                            <div class="col-md-5">
                                                <h5 class=" text-md-start text-center">ဖုန်းနံပါတ်-</h5>
                                            </div>
                                            <div class="col-md-7">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $purchaseRequests[0]->phone == null ? 'မရှိသေးပါ' : $purchaseRequests[0]->phone }}
                                                </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row my-4">
                                            <div class="col-md-5">
                                                <h5 class=" text-md-start text-center">နေရပ်လိပ်စာ အပြည့်အစုံ-</h5>
                                            </div>
                                            <div class="col-md-7">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold "
                                                    style="line-height: 35px;">
                                                    {{ $purchaseRequests[0]->address }}
                                                </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row my-4">
                                            <div class="col-md-5">
                                                <h5 class=" text-md-start text-center">နေထိုင်သည့်မြို့-</h5>
                                            </div>
                                            <div class="col-md-7">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $purchaseRequests[0]->city }}
                                                </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row my-3">
                                            <div class="col-md-5">
                                                <h5 class=" text-md-start text-center">မြို့နယ်-</h5>
                                            </div>
                                            <div class="col-md-7">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $purchaseRequests[0]->township }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <h5 style="line-height: 35px">စိုက်ပျိုးမြေ
                                            {{ $purchaseRequests[0]->farm_size_acre }} ဧကတွင် စိုက်ပျိုးထားသော
                                            {{ $purchaseRequests[0]->crop_name }} သီးနှံ၏</h5>
                                        <div class="row my-3">
                                            <div class="col-6">
                                                <h5>လက်ရှိသီးနှံပမာဏ-</h5>
                                            </div>
                                            <div class="col-6">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 fw-bold">
                                                    {{ $purchaseRequests[0]->total_quantity }}
                                                    @if ($purchaseRequests[0]->unit == 'basket')
                                                        တင်း
                                                    @elseif ($purchaseRequests[0]->unit == 'viss')
                                                        ပိဿာ
                                                    @elseif ($purchaseRequests[0]->unit == 'kg')
                                                        ကီလိုဂရမ်
                                                    @elseif ($purchaseRequests[0]->unit == 'ton')
                                                        တန်
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col-6">
                                                <h5>တောင်းခံပမာဏ-</h5>
                                            </div>
                                            <div class="col-6">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 fw-bold">
                                                    {{ $purchaseRequests[0]->requested_quantity }}
                                                    @if ($purchaseRequests[0]->unit == 'basket')
                                                        တင်း
                                                    @elseif ($purchaseRequests[0]->unit == 'viss')
                                                        ပိဿာ
                                                    @elseif ($purchaseRequests[0]->unit == 'kg')
                                                        ကီလိုဂရမ်
                                                    @elseif ($purchaseRequests[0]->unit == 'ton')
                                                        တန်
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="row my-3">
                                            <div class="col-6">
                                                <h5>ကမ်းလှမ်းဈေး-</h5>
                                                <span style="font-size: 15px;">(တစ် @if ($purchaseRequests[0]->unit == 'basket')
                                                        တင်း
                                                    @elseif ($purchaseRequests[0]->unit == 'viss')
                                                        ပိဿာ
                                                    @elseif ($purchaseRequests[0]->unit == 'kg')
                                                        ကီလိုဂရမ်
                                                    @elseif ($purchaseRequests[0]->unit == 'ton')
                                                        တန်
                                                    @endif ဈေးနှုန်း)</span>
                                            </div>
                                            <div class="col-6">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 fw-bold">
                                                    {{ $purchaseRequests[0]->offered_price }} ကျပ်
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
