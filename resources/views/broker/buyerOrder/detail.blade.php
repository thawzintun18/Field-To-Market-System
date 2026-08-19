@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ဝယ်ယူအော်ဒါအသေးစိတ်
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
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none" href="{{ route('buyerOrder#list') }}">
                            <span class="text-body fs-14 hover">
                                ဝယ်ယူအော်ဒါစာရင်း
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <span class="text-secondary">
                            ဝယ်ယူအော်ဒါအသေးစိတ်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <h3 class="mb-0">
                ဝယ်ယူအော်ဒါအသေးစိတ်အချက်အလက်
            </h3>

            <div class="card-body mt-3">
                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            ကုန်သည်အမည်
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $buyerOrders[0]->business_name }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            သီးနှံအမည်
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $buyerOrders[0]->crop_name }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            အရည်အသွေးလိုအပ်ချက်
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            Grade{{ $buyerOrders[0]->quality_requirement }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            လိုအပ်သော ပမာဏ
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $buyerOrders[0]->quantity_required }}
                            @if ($buyerOrders[0]->unit == 'basket')
                                တင်း
                            @elseif ($buyerOrders[0]->unit == 'viss')
                                ပိဿာ
                            @elseif ($buyerOrders[0]->unit == 'kg')
                                ကီလိုဂရမ်
                            @elseif ($buyerOrders[0]->unit == 'ton')
                                တန်
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            မျှော်မှန်းဈေးနှုန်း(တစ်
                            @if ($buyerOrders[0]->unit == 'basket')
                                တင်း
                            @elseif ($buyerOrders[0]->unit == 'viss')
                                ပိဿာ
                            @elseif ($buyerOrders[0]->unit == 'kg')
                                ကီလိုဂရမ်
                            @elseif ($buyerOrders[0]->unit == 'ton')
                                တန်
                            @endif
                            လျှင်)
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $buyerOrders[0]->expected_price_range }}ကျပ်
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            အခြေအနေ
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            @if ($buyerOrders[0]->status == 'pending')
                                စောင့်ဆိုင်းနေသည်
                            @elseif($buyerOrders[0]->status == 'processing')
                                စတင်လုပ်ဆောင်နေသည်
                            @elseif($buyerOrders[0]->status == 'partial')
                                တချို့ပဲရသေးသည်
                            @elseif($buyerOrders[0]->status == 'fulfilled')
                                အပြည့်ရပြီ
                            @elseif($buyerOrders[0]->status == 'cancelled')
                                ပယ်ဖျက်လိုက်သည်
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            ဖုန်းနံပါတ်
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $buyerOrders[0]->phone == null ? 'မရှိသေးပါ' : $buyerOrders[0]->phone }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            လိုအပ်သည့်နေ့
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $buyerOrders[0]->needed_by_date }}
                        </div>
                    </div>

                    {{-- <div class="col-md-12">
                        <label class="form-label fw-semibold text-muted">
                            ပို့ဆောင်ရမည့်မြို့
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $buyerOrders[0]->delivery_city }}
                        </div>
                    </div> --}}

                    <div class="col-md-12">
                        <label class="form-label fw-semibold text-muted">
                            ပို့ဆောင်ရမည့်လိပ်စာ
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $buyerOrders[0]->delivery_location }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 p-20">
                <h3>ငွေတောင်းခံလွှာစာရင်း</h3>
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
                    <div class="d-flex justify-content-end">

                        <div class="">

                            @if ($buyer_invoice)
                                <button class="btn btn-success fs-16 fw-normal text-white mt-md-3 mt-3" >
                                    ငွေတောင်းခံလွှာ ဖန်တီးပြီးဖြစ်ပါသည်
                                </button>
                            @else
                                @if ($hasPaymentMethod)
                                    @if ($buyerOrders[0]->status == 'fulfilled')
                                        <a href="{{ route('invoice#directPage', $buyerOrders[0]->id) }}"
                                            class="btn btn-info fs-16 fw-normal text-white mt-md-0 mt-2"
                                            style="line-height: 30px">ငွေတောင်းခံလွှာ
                                            အသစ် <br> ထည့်သွင်းရန်</a>
                                    @endif
                                @else
                                    @if ($buyerOrders[0]->status == 'fulfilled')
                                        <button class="btn btn-info fs-16 fw-normal text-white mt-md-0 mt-2"
                                            style="line-height: 30px" disabled>ငွေတောင်းခံလွှာ
                                            အသစ် <br> ထည့်သွင်းရန်
                                            <small class="text-danger d-block mt-2">
                                                ငွေလက်ခံအကောင့် မထည့်သွင်းရသေးပါ။ <br> ဦးစွာ ငွေလက်ခံအကောင့် ထည့်သွင်းပေးပါ။
                                            </small></button>
                                    @endif
                                @endif
                            @endif

                        </div>

                    </div>
                </div>
            </div>
            <div class="default-table-area mx-minus-1 table-to-do-list">
                <div class="table-responsive">
                    <table class="table align-middle w-100">
                        <thead>
                            <tr>
                                <th class="fw-medium" scope="col">
                                    ငွေတောင်းခံလွှာအမှတ်
                                </th>
                                <th class="fw-medium" scope="col">
                                    တစ်
                                    @if ($unit == 'basket')
                                        တင်း
                                    @elseif ($unit == 'viss')
                                        ပိဿာ
                                    @elseif ($unit == 'kg')
                                        ကီလိုဂရမ်
                                    @elseif ($unit == 'ton')
                                        တန်
                                    @endif ဈေးနှုန်း
                                </th>
                                <th class="fw-medium" scope="col">
                                    စုစုပေါင်းကျသင့်ငွေ
                                </th>
                                <th class="fw-medium" scope="col">
                                    အခြေအနေ
                                </th>
                                <th class="fw-medium" scope="col">
                                    ထုတ်ပေးသည့်ရက်စွဲ
                                </th>
                                <th class="fw-medium" scope="col">
                                    လုပ်ဆောင်ချက်
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($invoice->count() > 0)
                                @foreach ($invoice as $item)
                                    <tr>
                                        <td class="text-secondary">
                                            {{ $item->invoice_no }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->unit_price }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->total_amount }}ကျပ်
                                        </td>
                                        <td class="text-secondary">
                                            @if ($item->status == 'pending')
                                                ကုန်သည် မပေးရသေး
                                            @elseif($item->status == 'partial_paid')
                                                တစ်စိတ်တစ်ပိုင်းပေးပြီး
                                            @elseif($item->status == 'paid')
                                                အပြည့်ပေးပြီး
                                            @endif
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->issued_at }}
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end" style="gap: 12px;">
                                                <div class=" d-flex justify-content-center">
                                                    @if ($item->status == 'pending')
                                                        <a href="{{ route('invoice#edit', $item->id) }}" class="mx-1"><i
                                                                class="fa-solid fa-pen-to-square text-primary fs-4"></i></a>
                                                    @endif

                                                    @if ($item->status == 'partial_paid' || $item->status == 'paid')
                                                        <a href="{{ route('brokerPayment#list' , $item->id) }}" class=" text-decoration-none text-primary">ငွေပေးချေထားမှုများကိုကြည့်ရန်</a>
                                                    @endif

                                                    @if ($item->status == 'pending' || $item->status == 'paid')
                                                        <button class="mx-1 border-0 bg-transparent"
                                                            onclick="DeleteData({{ $item->id }})"><i
                                                                class="fa-solid fa-trash text-danger fs-4"></i></button>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="6" class=" text-primary text-center">
                                        ငွေတောင်းခံလွှာများ မရှိသေးပါ</td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
                <div
                    class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                    <span>{{ $invoice->links() }}</span>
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
                        text: "ငွေတောင်းခံလွှာကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/broker/invoice/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection
