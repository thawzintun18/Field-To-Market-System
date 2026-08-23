@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ရိတ်သိမ်းမှုစာရင်း</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer-crop#list') }}">သီးနှံစိုက်ပျိုးမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('harvest#list', $farmer_crop_id) }}">ရိတ်သိမ်းမှုစာရင်း</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-2">
                {{-- <div class=""><a href="{{ route('harvest#directPage', $farmer_crop_id) }}" class=" add-btn"><i
                            class=" me-2 fa-solid fa-plus"></i>ရိတ်သိမ်းမှုအသစ်ထည့်ရန်</a></div> --}}
                <div class="d-md-flex justify-content-end mt-1">
                    <div class=" me-2 mt-2">
                        <a href="{{ route('harvest#directPage', $farmer_crop_id) }}" class=" add-btn"><i
                                class=" me-2 fa-solid fa-plus"></i>ရိတ်သိမ်းမှုအသစ်ထည့်ရန်</a> <br>
                        @if ($farmer_crop[0]->status == 'READY_TO_SELL' || $farmer_crop[0]->status == 'SOLD')
                            <small class=" d-block text-danger mt-3" style="line-height: 30px">ဤသီးနှံသည်
                                ဝယ်ယူနိုင်သောအခြေအနေသို့ <br>
                                ရောက်ရှိပြီးဖြစ်သောကြောင့်
                                ရိတ်သိမ်းစာရင်း <br> ထပ်မံထည့်သွင်း၍ မရတော့ပါ။</small>
                        @endif
                    </div>
                    <div class=" mt-md-0 mt-3">
                        <a href="{{ route('farmer-crop#list') }}" class=" btn btn-success rounded-5 px-3">နောက်သို့</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class=" d-md-flex justify-content-between my-2">
                <h5 class="">စိုက်ပျိုးမြေ {{ $farmer_crop[0]->farm_size_acre }} ဧကတွင် စိုက်ပျိုးထားသော
                    {{ $farmer_crop[0]->name }}သီးနှံ၏ ရိတ်သိမ်းမှုစာရင်း</h5>

                <div class="">
                    <p class=" fs-5">စုစုပေါင်းသီးနှံအထွက်ပမာဏ - {{ $farmer_crop[0]->total_quantity }}
                        @if ($farmer_crop[0]->unit == 'basket')
                            တင်း
                        @elseif ($farmer_crop[0]->unit == 'viss')
                            ပိဿာ
                        @elseif ($farmer_crop[0]->unit == 'kg')
                            ကီလိုဂရမ်
                        @elseif ($farmer_crop[0]->unit == 'ton')
                            တန်
                        @endif
                    </p>
                </div>
            </div>
            <div class="table-section col">
                <div class="purchase-table-wrapper">
                    <table class="purchase-table">

                        <thead>
                            <tr>
                                <th class="col-owner">ရိတ်သိမ်းသည့်ရက်စွဲ</th>
                                <th class="col-station">ရိတ်သိမ်းရရှိသည့် အရေအတွက်</th>
                                <th class="col-farm">မှတ်ချက်</th>
                                <th class="col-action">လုပ်ဆောင်ချက်</th>
                            </tr>
                        </thead>

                        <tbody>

                            @if ($harvest->count() > 0)
                                @foreach ($harvest as $item)
                                    <tr>
                                        <td> {{ $item->harvest_date }} </td>
                                        <td> {{ $item->quantity }}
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
                                        <td> {{ $item->notes }} </td>
                                        <td>

                                            @if ($farmer_crop[0]->status == 'READY_TO_SELL' || $farmer_crop[0]->status == 'SOLD')
                                                @if ($farmer_crop[0]->status == 'READY_TO_SELL')
                                                    <p>ဝယ်လို့ရပြီ</p>
                                                @elseif($farmer_crop[0]->status == 'SOLD')
                                                    <p>ရောင်းချပြီးပြီ</p>
                                                @endif
                                            @else
                                                <a href="{{ route('harvest#edit', $item->id) }}"
                                                    class="mx-1 btn btn-outline-secondary"><i
                                                        class="fa-solid fa-pen-to-square fs-md-5 fs-4"></i></a>
                                                <button class="mx-1 btn btn-outline-danger"
                                                    onclick="DeleteData({{ $item->id }})"><i
                                                        class="fa-solid fa-trash fs-md-5 fs-5"></i></button>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="4" class=" text-primary">သီးနှံရိတ်သိမ်းမှု မရှိသေးပါ</td>
                                </tr>
                            @endif

                        </tbody>

                    </table>
                </div>
            </div>

        </div>
        <div class="row mt-2">
            <div class="col-3 offset-9">
                <span>{{ $harvest->links() }}</span>
            </div>
        </div>
    </div>
@endsection

@section('DeleteData')
    <script>
        function DeleteData(id) {
            Swal.fire({
                title: "သေချာပါသလား?",
                text: "ဖျက်ပြီးပါက ပြန်လည်ရယူ၍ မရနိုင်ပါ။",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "ဖျက်မည်",
                cancelButtonText: "မဖျက်တော့ပါ"
            }).then((result) => {

                if (result.isConfirmed) {

                    Swal.fire({
                        title: "ဖျက်ပြီးပါပြီ!",
                        text: "ရိတ်သိမ်းမှု အချက်အလက်ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/farmer/harvest/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection
