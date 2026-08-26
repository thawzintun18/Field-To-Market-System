@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                သီးနှံဝယ်ယူမှုမှတ်တမ်းများ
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
                        <span class="text-secondary">
                            သီးနှံဝယ်ယူမှုမှတ်တမ်းများ
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-end align-items-center flex-wrap gap-3 p-20">
                <form action="{{ route('purchase#list') }}" method="get">
                    <div class="input-group">
                        <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                            placeholder="Enter Search Key...">
                        <button type="submit" class=" btn bg-dark text-white"> <i class="fa-solid fa-magnifying-glass"></i>
                        </button>
                    </div>
                </form>
            </div>
            <div class="default-table-area mx-minus-1 table-to-do-list">
                <div class="table-responsive">
                    <table class="table align-middle w-100">
                        <thead>
                            <tr>
                                <th class="fw-medium" scope="col">
                                    စိုက်ပျိုးသူအမည်
                                </th>
                                <th class="fw-medium" scope="col">
                                    ၀ယ်ယူလိုက်သောသီးနှံ
                                </th>
                                <th class="fw-medium" scope="col">
                                    အသားတင်အလေးချိန်
                                </th>
                                <th class="fw-medium" scope="col">
                                    စုစုပေါင်းကျသင့်ငွေ
                                </th>
                                <th class="fw-medium" scope="col">
                                    ဝယ်ယူသည့်ရက်စွဲ
                                </th>
                                <th class="fw-medium" scope="col">
                                    လုပ်ဆောင်ချက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($purchase->count() > 0)
                                @foreach ($purchase as $item)
                                    <tr>
                                        <td class="text-secondary">
                                            {{ $item->name }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->crop_name }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->net_weight }}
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
                                        <td class="text-secondary">
                                            {{ $item->total_amount }} ကျပ်
                                        </td>
                                        <td class="text-secondary"> {{ $item->purchased_at }} </td>
                                        <td>
                                            <div class="d-flex justify-content-end" style="gap: 12px;">
                                                <div class=" d-flex justify-content-center">
                                                    <a href="{{ route('purchase#detail', $item->purchase_id) }}"
                                                        class="mx-1"><i class="fa-solid fa-eye text-primary fs-4"></i></a>
                                                    {{-- <button class="mx-1 border-0 bg-transparent"
                                                        onclick="DeleteData({{ $item->purchase_id }})"><i
                                                            class="fa-solid fa-trash text-danger fs-4"></i></button> --}}

                                                    <div class=" d-flex align-items-center">
                                                        <div class=" mx-3">
                                                            @if ($item->already_payment)
                                                                @if ($item->already_qualityGrade)
                                                                    @if ($item->already_qualityCheck)
                                                                        <div class="d-flex gap-3">
                                                                            <p class=" text-success">
                                                                                သီးနှံအရည်အသွေးစစ်ဆေးပြီးပါပြီ
                                                                            </p>

                                                                            <a href="{{ route('puchasePayment#show', $item->purchase_id) }}"
                                                                                class=" text-primary text-decoration-none">ငွေပေးချေရန်</a>
                                                                        </div>
                                                                    @else
                                                                        <div class="d-flex gap-3">
                                                                            <a href="{{ route('quality_check#directPage', $item->purchase_id) }}"
                                                                                class=" text-primary text-decoration-none">သီးနှံအရည်အသွေးစစ်ဆေးရန်</a>

                                                                            <a href="{{ route('puchasePayment#show', $item->purchase_id) }}"
                                                                                class=" text-primary text-decoration-none">ငွေပေးချေရန်</a>
                                                                        </div>
                                                                    @endif
                                                                @else
                                                                    <div class="d-flex gap-3">
                                                                        <a href="{{ route('quality_grade#directPage') }}"
                                                                            class=" text-primary text-decoration-none">အရည်အသွေးအဆင့်
                                                                            <br> (Grade A, B, C) ကို <br> အရင်သတ်မှတ်ရန်</a>

                                                                        <a href="{{ route('puchasePayment#show', $item->purchase_id) }}"
                                                                            class=" text-primary text-decoration-none">ငွေပေးချေရန်</a>
                                                                    </div>
                                                                @endif
                                                            @else
                                                                <a href="{{ route('puchasePayment#show', $item->purchase_id) }}"
                                                                    class=" text-primary text-decoration-none">ငွေပေးချေရန်</a>
                                                            @endif

                                                        </div>

                                                        {{-- <div>
                                                            <a href="{{ route('puchasePayment#show', $item->purchase_id) }}"
                                                                class=" text-primary text-decoration-none">ငွေပေးချေရန်</a>
                                                        </div> --}}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class=" text-primary text-center">ဝယ်ယူတောင်းဆိုချက်များ မရှိသေးပါ
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span>{{ $purchase->links() }}</span>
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
                        text: "ဝယ်ယူမှုမှတ်တမ်းကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/broker/purchase/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection
