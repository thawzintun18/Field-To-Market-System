@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                သီးနှံဝယ်ယူမှု အသေးစိတ်အချက်အလက်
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
                    <li aria-current="page" class="breadcrumb-item active">
                        <a href="{{ route('purchase#list') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                သီးနှံဝယ်ယူမှုမှတ်တမ်းများ
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            အသေးစိတ်အချက်အလက်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>
        <div class="d-flex justify-content-end ">
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i>
            ပြန်သွားမည်
        </a>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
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

                        {{-- <tr>
                            <td class="label">သီးနှံဝယ်ယူသော အဝယ်ဒိုင်အမည်</td>
                            <td> {{ $purchase[0]->station_name }} </td>
                        </tr> --}}

                        <tr>
                            <td>ရောင်းသူအမည်</td>
                            <td> {{ $purchase[0]->name }} </td>
                        </tr>

                        <tr>
                            <td>ဝယ်ယူလိုက်သော သီးနှံ</td>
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
