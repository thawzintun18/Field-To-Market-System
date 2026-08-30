@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                တောင်သူများ၏ စိုက်ပျိုးသီးနှံများ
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
                            စိုက်ပျိုးသီးနှံစာရင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-end align-items-center flex-wrap gap-3 p-20">
                <form action="{{ route('purchase_request#farmer_crop_list') }}" method="get">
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
                                    ဖုန်းနံပါတ်
                                </th>
                                <th class="fw-medium" scope="col">
                                    စိုက်ပျိုးမြေဧက
                                </th>
                                <th class="fw-medium" scope="col">
                                    စိုက်ပျိုးသီးနှံ
                                </th>
                                <th class="fw-medium" scope="col">
                                    စုစုပေါင်းအထွက်နှုန်း
                                </th>
                                <th class="fw-medium" scope="col">
                                    စိုက်ပျိုးမှုအခြေအနေ
                                </th>
                                <th class="fw-medium" scope="col">
                                    လုပ်ဆောင်ချက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($farmer_crop->count() > 0)
                                @foreach ($farmer_crop as $item)
                                    <tr>
                                        <td class="text-body">
                                            {{ $item->farmer_name }}
                                        </td>
                                        <td class="text-body">
                                            {{ $item->farmer_phone }}
                                        </td>
                                        <td class="text-body">
                                            {{ $item->farm_size_acre }} ဧက
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->name }}
                                        </td>
                                        <td class="text-body">

                                            @if ($item->total_quantity == null)
                                                <p class=" text-warning">သီးနှံမရိတ်သိမ်းရသေးပါ</p>
                                            @elseif($item->farmer_total_quantity == 0)
                                                <p class=" text-danger">မရှိတော့ပါ</p>
                                            @else
                                                {{ $item->total_quantity }}
                                                @if ($item->unit == 'basket')
                                                    တင်း
                                                @elseif ($item->unit == 'viss')
                                                    ပိဿာ
                                                @elseif ($item->unit == 'kg')
                                                    ကီလိုဂရမ်
                                                @elseif ($item->unit == 'ton')
                                                    တန်
                                                @endif
                                            @endif

                                        </td>
                                        <td>

                                            @if ($item->status == 'PLANTED')
                                                <span
                                                    class="text-warning bg-warning bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    စိုက်ပြီး
                                                </span>
                                            @elseif($item->status == 'GROWING')
                                                <span
                                                    class="text-warning bg-warning bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    ကြီးထွားနေဆဲ
                                                </span>
                                            @elseif($item->status == 'HARVESTED')
                                                <span
                                                    class="text-primary bg-primary bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    ရိတ်သိမ်းပြီး
                                                </span>
                                            @elseif($item->status == 'READY_TO_SELL')
                                                <span
                                                    class="text-success bg-success bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    ဝယ်လို့ရပြီ
                                                </span>
                                            @elseif($item->status == 'SOLD')
                                                <span
                                                    class="text-primary bg-primary bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    ရောင်းပြီး
                                                </span>
                                            @elseif($item->status == 'CANCELLED')
                                                <span
                                                    class="text-danger bg-danger bg-opacity-10 fs-15 fw-normal d-inline-block default-badge">
                                                    ပျက်စီး
                                                </span>
                                            @endif

                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end" style="gap: 12px;">
                                                <div class=" d-flex justify-content-between gap-2">
                                                    <div class="">
                                                        <a href="{{ route('purchase_request#farmer_crop_detail', $item->id) }}"
                                                            class=" mx-1 btn btn-outline-primary w-100 border-0"><i
                                                                class="fa-solid fa-eye"></i></a>
                                                    </div>
                                                    @if ($item->total_quantity == null)
                                                        <p class=" mt-2 text-warning">၀ယ်ယူခွင့် တင်မရ‌သေးပါ</p>
                                                    @elseif($item->farmer_total_quantity == 0)
                                                        <p class=" mt-2 text-danger">၀ယ်ယူခွင့် တင်မရတော့ပါ</p>
                                                    @else
                                                        @if ($item->status == 'READY_TO_SELL')
                                                            <div class="">
                                                                <a href="{{ route('purchase_request#directPage', $item->id) }}"
                                                                    class=" btn btn-outline-secondary">ဝယ်ယူခွင့်တောင်းခံချက်
                                                                    ထည့်ရန်</a>
                                                            </div>
                                                        @endif
                                                    @endif

                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class=" text-primary text-center">တောင်သူများ၏ စိုက်ပျိုးသီးနှံစာရင်း
                                        မရှိသေးပါ</td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span>{{ $farmer_crop->links() }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
