@extends('buyer.layout.main')

@section('content')

    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> ဝယ်ယူအော်ဒါစာရင်း </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">ဝယ်ယူအော်ဒါစာရင်း</li>
                </ol>
            </nav>
        </div>
        <hr>

        <div class="card shadow table-card">

            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">ဝယ်ယူအော်ဒါစာရင်း</h4>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle text-center">

                        <thead>

                            <tr>
                                <th>အော်ဒါတင်လိုက်သော အ၀ယ်ဒိုင်အမည်</th>
                                <th>သီးနှံအမျိုးအစား</th>
                                <th>လိုအပ်သော အရည်အသွေး</th>
                                <th>လိုအပ်သော ပမာဏ</th>
                                <th>မျှော်မှန်းဈေးနှုန်း</th>
                                <th>အခြေအနေ</th>
                                <th>QR Code</th>
                                <th>လုပ်ဆောင်ချက်</th>
                            </tr>

                        </thead>

                        <tbody>

                            @if ($buyerOrders->count() > 0)
                                @foreach ($buyerOrders as $item)
                                    <tr>
                                        <td> {{ $item->station_name }} </td>
                                        <td> {{ $item->crop_name }} </td>
                                        <td> Grade{{ $item->quality_requirement }} </td>
                                        <td> {{ $item->quantity_required }}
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
                                        <td> {{ $item->expected_price_range }} </td>
                                        <td>
                                            @if ($item->status == 'pending')
                                                စောင့်ဆိုင်းနေသည်
                                            @elseif($item->status == 'processing')
                                                စတင်လုပ်ဆောင်နေသည်
                                            @elseif($item->status == 'partial')
                                                တချို့ပဲရသေးသည်
                                            @elseif($item->status == 'fulfilled')
                                                အပြည့်ရပြီ
                                            @elseif($item->status == 'cancelled')
                                                ပယ်ဖျက်လိုက်သည်
                                            @endif
                                            <br>

                                            @if ($item->is_needed_date_expired)
                                                <span
                                                    class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-3 py-2 mt-2">
                                                    <i class="fas fa-calendar-xmark me-1"></i>
                                                    လိုအပ်သည့်ရက် ကျော်လွန်နေပါသည်
                                                </span>
                                                <div class="small text-danger mt-1" style="line-height: 30px;">
                                                    ဆက်လက်မှာယူလိုပါကပြင်နိုင်ပါသည်
                                                </div>
                                            @elseif ($item->is_needed_date_expired)
                                                အော်ဒါပို့ဆောင်လိုက်ပါသည်
                                            @endif
                                        </td>
                                        <td class="text-secondary">
                                            {!! QrCode::size(70)->generate(route('buyer-order#detail', $item->id)) !!}
                                        </td>
                                        <td>
                                            <a href="{{ route('buyer-order#detail', $item->id) }}" class=" mx-1"><i
                                                    class="fa-solid fa-eye text-info fs-4"></i></a>
                                            @if ($item->status == 'pending' || $item->is_needed_date_expired)
                                                <a href="{{ route('buyer-order#edit', [$item->id, $item->broker_id]) }}"
                                                    class="mx-1"><i
                                                        class="fa-solid fa-pen-to-square text-primary fs-4"></i></a>
                                            @endif
                                            @if ($item->status == 'pending' || $item->is_needed_date_expired)
                                                <button class="mx-1 border-0 bg-transparent"
                                                    onclick="DeleteData({{ $item->id }})"><i
                                                        class="fa-solid fa-trash text-danger fs-4"></i></button>
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7">ဝယ်ယူအော်ဒါစာရင်းများ မရှိသေးပါ</td>
                                </tr>
                            @endif


                        </tbody>

                    </table>

                </div>

                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span>{{ $buyerOrders->links() }}</span>
                </div>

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
                        text: "ဂိုဒေါင်ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/buyer/buyer-order/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection
