@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ရောင်းချပြီးသောသီးနှံစာရင်း၏ အသေးစိတ်အချက်အလက်များ</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer_purchase#list') }}">အဝယ်ဒိုင်၏ ဝယ်ယူတောင်းဆိုမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer-purchase#detail', $purchase[0]->purchase_id) }}">ရောင်းချပြီးသောသီးနှံစာရင်း
                        အသေးစိတ်ကြည့်ရှုရန်</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer_purchase#list') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="card w-100">
            <div class="card-body">
                <div class="voucher">

                    <div class="text-center">

                        <img src="{{ asset('Image/logo.jpg') }}" class="voucher-logo mb-2">

                        <div class="voucher-title">
                            FIELD TO MARKET SYSTEM
                        </div>

                        <div class="sub-title">
                            သီးနှံဝယ်ယူမှု ဘောင်ချာ
                        </div>

                    </div>

                    <hr>

                    <div class="row mb-4">

                        <div class="col-md-6 offset-md-6 text-end">
                            <strong>Date :</strong> {{ $purchase[0]->purchased_at }}
                        </div>

                    </div>

                    <div class="section-title">
                        ဝယ်ယူမှုအချက်အလက်
                    </div>

                    <table class="table table-bordered">

                        <tr>
                            <td>သီးနှံဝယ်ယူသော အဝယ်ဒိုင်အမည်</td>
                            <td> {{ $purchase[0]->station_name }} </td>
                        </tr>

                        <tr>
                            <td>ရောင်းသူအမည်</td>
                            <td> {{ $purchase[0]->name }} </td>
                        </tr>

                        <tr>
                            <td>ရောင်းလိုက်သော သီးနှံ</td>
                            <td> {{ $purchase[0]->crop_name }} </td>
                        </tr>

                        <tr>
                            <td>စုစုပေါင်းအလေးချိန်</td>
                            <td> {{ $purchase[0]->total_gross_weight }}
                                @if ($purchase[0]->unit == 'basket')
                                    တင်း
                                @elseif ($purchase[0]->unit == 'viss')
                                    ပိဿာ
                                @elseif ($purchase[0]->unit == 'kg')
                                    ကီလိုဂရမ်
                                @elseif ($purchase[0]->unit == 'ton')
                                    တန်
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td>လျော့ချအလေးချိန်</td>
                            <td> {{ $purchase[0]->total_deduction }}
                                @if ($purchase[0]->unit == 'basket')
                                    တင်း
                                @elseif ($purchase[0]->unit == 'viss')
                                    ပိဿာ
                                @elseif ($purchase[0]->unit == 'kg')
                                    ကီလိုဂရမ်
                                @elseif ($purchase[0]->unit == 'ton')
                                    တန်
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td>အသားတင်အလေးချိန်</td>
                            <td> {{ $purchase[0]->net_weight }}
                                @if ($purchase[0]->unit == 'basket')
                                    တင်း
                                @elseif ($purchase[0]->unit == 'viss')
                                    ပိဿာ
                                @elseif ($purchase[0]->unit == 'kg')
                                    ကီလိုဂရမ်
                                @elseif ($purchase[0]->unit == 'ton')
                                    တန်
                                @endif
                            </td>
                        </tr>

                        <tr>
                            <td>တစ်တင်းဈေးနှုန်း</td>
                            <td> {{ $purchase[0]->price_per_unit }} ကျပ် </td>
                        </tr>

                        <tr>
                            <td>စုစုပေါင်းကျသင့်ငွေ</td>
                            <td class="fw-bold text-success">
                                {{ $purchase[0]->total_amount }} ကျပ်
                            </td>
                        </tr>

                        <tr>
                            <td>ငွေပေးချေခြင်း</td>
                            <td>
                                @if ($purchase[0]->remaining_amount == '၀')
                                    <span class="badge bg-success">ပေးချေပြီး</span>
                                @elseif ($purchase[0]->paid_amount != '၀')
                                    <span class="badge bg-warning text-dark">တစ်စိတ်တစ်ပိုင်း</span>
                                    <br>
                                    <small class="text-muted">
                                        {{ $purchase[0]->paid_amount }} / {{ $purchase[0]->total_amount }} ကျပ်
                                    </small>
                                @else
                                    <span class="badge bg-danger">မပေးချေရသေး</span>
                                @endif


                            </td>
                        </tr>

                    </table>

                    {{-- <div class="row signature">

                        <div class="col-6 d-flex justify-content-start">
                            <div>
                                ရောင်းသူလက်မှတ်
                            </div>
                        </div>

                        <div class="col-6 d-flex justify-content-end">
                            <div>
                                အဝယ်ဒိုင်တာဝန်ခံလက်မှတ်
                            </div>
                        </div>

                    </div> --}}

                </div>
            </div>
        </div>
    </div>
@endsection
