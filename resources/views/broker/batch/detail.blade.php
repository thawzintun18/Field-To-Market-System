@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                Batch အတွင်းရှိ ဝယ်ယူထားသောသီးနှံများ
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
                        <a href="{{ route('warehouse#directPage') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                ဂိုဒေါင်စာရင်း
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <a href="{{ route('warehouse#detail', $warehouse->id) }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                ဂိုဒေါင်အသေးစိတ်အချက်အလက်
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            Batch အတွင်းရှိ ဝယ်ယူထားသောသီးနှံများ
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                <h3>{{ $batch->batch_code }} အတွင်းရှိ ဝယ်ယူထားသောသီးနှံများ</h3>
                <div class=" d-md-flex justify-content-end gap-2">
                    <form action="" method="get">
                        <div class="input-group mt-3">
                            <input type="text" name="searchKey" value="{{ request('searchKey') }}" class=" form-control"
                                placeholder="Enter Search Key...">
                            <button type="submit" class=" btn bg-dark text-white"> <i
                                    class="fa-solid fa-magnifying-glass"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="default-table-area mx-minus-1 table-to-do-list">
                <div class="table-responsive">
                    <table class="table align-middle w-100">
                        <thead>
                            <tr>
                                <th class="fw-medium" scope="col">
                                    ဝယ်ယူသည့်ရက်စွဲ
                                </th>
                                <th class="fw-medium" scope="col">
                                    သီးနှံအမျိုးအစား
                                </th>
                                <th class="fw-medium" scope="col">
                                    အရည်အသွေးအဆင့်
                                </th>
                                <th class="fw-medium" scope="col">
                                    အသားတင်အလေးချိန်
                                </th>
                                <th class="fw-medium" scope="col">
                                    လုပ်ဆောင်ချက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($purchaseList->count() > 0)
                                @foreach ($purchaseList as $item)
                                    <tr>
                                        <td class="text-secondary">
                                            {{ $item->purchased_at }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->crop_name }}
                                        </td>
                                        <td class="text-secondary">
                                            Grade {{ $item->grade_name }}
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
                                        <td>
                                            <div class="d-flex justify-content-end" style="gap: 12px;">
                                                <div class=" d-flex justify-content-center">
                                                    <a href="{{ route('purchase#detail', $item->purchase_id) }}"
                                                        class=" mx-1"><i
                                                            class="fa-solid fa-eye text-secondary fs-4"></i></a>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class=" text-primary text-center">
                                        Batch အတွင်းရှိ ဝယ်ယူထားသောသီးနှံများ မရှိသေးပါ</td>
                                </tr>
                            @endif


                        </tbody>
                    </table>
                </div>
                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span>{{ $purchaseList->links() }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
