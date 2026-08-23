@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> Batch စာရင်း </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#brokerList') }}"
                            class=" text-decoration-none">အဝယ်ဒိုင်စာရင်း</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('buyer-order#warehouseList', $warehouse_id) }}"
                            class=" text-decoration-none">ဂိုဒေါင်စာရင်း</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Batch စာရင်း</li>
                </ol>
            </nav>
        </div>
        <hr>

        <div class="card shadow table-card">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Batch စာရင်း</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle text-center">

                        <thead>

                            <tr>
                                <th>ဂိုဒေါင်အမည်</th>
                                <th>သီးနှံအမျိုးအစား</th>
                                <th>အရည်အသွေးအဆင့်</th>
                                <th>စုစုပေါင်းပမာဏ</th>
                                <th>လုပ်ဆောင်ချက်</th>
                            </tr>

                        </thead>

                        <tbody>

                            @if ($batchList->count() > 0)
                                @foreach ($batchList as $item)
                                    <tr>
                                        <td> {{ $item->name }} </td>
                                        <td> {{ $item->crop_name }} </td>
                                        <td> Grade{{ $item->grade_name }} </td>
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
                                        <td>
                                            <a href="{{ route('buyer-order#directPage', [$item->broker_id, $item->batch_id]) }}"
                                                class=" text-decoration-none text-gradient-success w-100 mt-2">အော်ဒါတင်ရန်</a>
                                        </td>

                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class=" text-primary text-center">Batchများ မရှိသေးပါ</td>
                                </tr>
                            @endif


                        </tbody>

                    </table>

                </div>

            </div>

        </div>
    </div>
@endsection
