@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ဝယ်ယူတောင်းဆိုချက်များ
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
                            ဝယ်ယူတောင်းဆိုချက်များ
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-end align-items-center flex-wrap gap-3 p-20">
                <form action="{{ route('purchase_request#list') }}" method="get">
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
                                    စိုက်ပျိုးသီးနှံ
                                </th>
                                <th class="fw-medium" scope="col">
                                    တောင်းခံပမာဏ
                                </th>
                                <th class="fw-medium" scope="col">
                                    ကမ်းလှမ်းဈေး(တစ်
                                    @if ($purchaseRequests[0]['unit'] == 'basket')
                                        တင်း
                                    @elseif ($purchaseRequests[0]['unit'] == 'viss')
                                        ပိဿာ
                                    @elseif ($purchaseRequests[0]['unit'] == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($purchaseRequests[0]['unit'] == 'ton')
                                        တန်
                                    @endif
                                    လျှင်)
                                </th>
                                <th class="fw-medium" scope="col">
                                    အခြေအနေ
                                </th>
                                <th class="fw-medium" scope="col">
                                    လုပ်ဆောင်ချက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($purchaseRequests->count() > 0)
                                @foreach ($purchaseRequests as $item)
                                    <tr>
                                        <td class="text-body">
                                            {{ $item->name }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->crop_name }}
                                        </td>
                                        <td class="text-body">
                                            {{ $item->requested_quantity }}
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
                                            {{ $item->offered_price }} ကျပ်
                                        </td>
                                        <td>

                                            @if ($item->status == 'PENDING')
                                                <span
                                                    class="text-warning bg-warning bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    စောင့်ဆိုင်းနေသည်
                                                </span>
                                            @elseif($item->status == 'ACCEPTED')
                                                <span
                                                    class="text-success bg-success bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    လက်ခံသည်
                                                </span>
                                            @elseif($item->status == 'REJECTED')
                                                <span
                                                    class="text-danger bg-danger bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    ငြင်းပယ်သည်
                                                </span>
                                            @endif

                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end" style="gap: 12px;">
                                                <div class=" d-flex justify-content-center">
                                                    @if ($item->status == 'PENDING' || $item->status == 'REJECTED')
                                                        <a href="{{ route('purchase_request#edit', $item->id) }}"
                                                            class="mx-1"><i
                                                                class="fa-solid fa-pen-to-square text-primary fs-4"></i></a>
                                                        <button class="mx-1 border-0 bg-transparent"
                                                            onclick="DeleteData({{ $item->id }})"><i
                                                                class="fa-solid fa-trash text-danger fs-4"></i></button>
                                                    @endif

                                                    @if ($item->status == 'ACCEPTED')
                                                        @if ($item->already_purchase)
                                                            <p class=" text-success">ဝယ်ယူမှု ပြုလုပ်ပြီးပါပြီ</p>
                                                        @else
                                                            <a href="{{ route('purchase#directPage', [$item->farmer_crop_id, $item->id]) }}"
                                                                class=" text-primary text-decoration-none">ဝယ်ယူမှု
                                                                ပြုလုပ်ရန်</a>
                                                        @endif
                                                    @endif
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
                    <span>{{ $purchaseRequests->links() }}</span>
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
                        text: "ဝယ်ယူတောင်းဆိုချက်ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/broker/purchase_request/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection
