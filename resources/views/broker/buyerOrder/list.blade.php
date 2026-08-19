@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ဝယ်ယူအော်ဒါစာရင်း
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
                            ဝယ်ယူအော်ဒါစာရင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white rounded-10 border border-white mb-4">
            <div class="d-flex justify-content-end align-items-center flex-wrap gap-3 p-20">
                <form action="" method="get">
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
                                    ကုန်သည်အမည်
                                </th>
                                <th class="fw-medium" scope="col">
                                    သီးနှံအမည်
                                </th>
                                <th class="fw-medium" scope="col">
                                    အရည်အသွေးလိုအပ်ချက်
                                </th>
                                <th class="fw-medium" scope="col">
                                    လိုအပ်သော ပမာဏ
                                </th>
                                <th class="fw-medium" scope="col">
                                    မျှော်မှန်းဈေးနှုန်း(တစ်ယူနစ်လျှင်)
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
                            @if ($buyerOrders->count() > 0)
                                @foreach ($buyerOrders as $item)
                                    <tr>
                                        <td class="text-body">
                                            {{ $item->business_name }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->crop_name }}
                                        </td>
                                        <td class="text-secondary">
                                            {{ $item->quality_requirement }}
                                        </td>
                                        <td class="text-body">
                                            {{ $item->quantity_required }}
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
                                            {{ $item->expected_price_range }} ကျပ်
                                        </td>
                                        <td>

                                            {{-- <select
                                                class=" form-select status-change border border-2 border-success rounded-5"
                                                data-id="{{ $item->id }}">
                                                <option value="pending" {{ $item->status == 'pending' ? 'selected' : '' }}>
                                                    အော်ဒါအသစ်
                                                </option>
                                                <option value="processing"
                                                    {{ $item->status == 'processing' ? 'selected' : '' }}>
                                                    ဝယ်ယူဆောင်ရွက်နေသည်</option>
                                                <option value="partial" {{ $item->status == 'partial' ? 'selected' : '' }}>
                                                    တစ်စိတ်တစ်ပိုင်း ဖြည့်ဆည်းထားသည်</option>
                                                <option value="fulfilled"
                                                    {{ $item->status == 'fulfilled' ? 'selected' : '' }}>
                                                    အော်ဒါပြည့်စုံပြီး</option>
                                                <option value="cancelled"
                                                    {{ $item->status == 'cancelled' ? 'selected' : '' }}>
                                                    အော်ဒါပယ်ဖျက်ထားသည်</option>
                                            </select> --}}

                                            <select
                                                class="form-select status-change border border-2 border-success rounded-5"
                                                data-id="{{ $item->buyer_order_id }}">

                                                @if ($item->status == 'pending')
                                                    <option value="pending" selected>အော်ဒါအသစ်</option>
                                                    <option value="processing">ဝယ်ယူဆောင်ရွက်နေသည်</option>
                                                    <option value="cancelled">အော်ဒါပယ်ဖျက်ထားသည်</option>
                                                @elseif($item->status == 'processing')
                                                    <option value="processing" selected>ဝယ်ယူဆောင်ရွက်နေသည်</option>
                                                    <option value="partial">တစ်စိတ်တစ်ပိုင်း ဖြည့်ဆည်းထားသည်</option>
                                                    <option value="cancelled">အော်ဒါပယ်ဖျက်ထားသည်</option>
                                                @elseif($item->status == 'partial')
                                                    <option value="partial" selected>တစ်စိတ်တစ်ပိုင်း ဖြည့်ဆည်းထားသည်
                                                    </option>
                                                    <option value="fulfilled">အော်ဒါပြည့်စုံပြီး</option>
                                                @elseif($item->status == 'fulfilled')
                                                    <option value="fulfilled" selected>အော်ဒါပြည့်စုံပြီး</option>
                                                @elseif($item->status == 'cancelled')
                                                    <option value="cancelled" selected>အော်ဒါပယ်ဖျက်ထားသည်</option>
                                                @endif

                                            </select>

                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-end" style="gap: 12px;">
                                                <div class=" d-flex justify-content-center">
                                                    <a href="{{ route('buyerOrder#detail', $item->buyer_order_id) }}"
                                                        class="mx-1"><i
                                                            class="fa-solid fa-eye fs-md-5 text-primary fs-4"></i></a>
                                                    {{-- <a href="{{ route('broker#searchDriver') }}">
                                                        ကုန်သည်ဆီသို့ပေးပို့ရန်
                                                    </a> --}}
                                                    @if ($item->invoices_id != null)
                                                        <a href="{{ route('broker#driverList', $item->buyer_order_id) }}"
                                                            class="btn btn-primary btn-sm">
                                                            <i class="fa-solid fa-truck me-1"></i>
                                                        </a>
                                                    @endif
                                                    {{-- <a href="{{ route('broker#shipmentCreate', $item->buyer_order_id) }}"
                                                        class="btn btn-primary">
                                                        <i class="fa-solid fa-truck me-1"></i>
                                                        Create Shipment
                                                    </a> --}}
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="7" class=" text-primary text-center">ဝယ်ယူတောင်းဆိုချက်များ မရှိသေးပါ
                                    </td>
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

@section('JS-content')
    <script>
        $(document).ready(function() {

            $('.status-change').on('change', function() {

                let status = $(this).val();
                let id = $(this).data('id');

                // console.log(id);


                $.ajax({
                    url: "{{ route('buyerOrder#select') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        id: id,
                        status: status
                    },
                    success: function(response) {

                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'အောင်မြင်ပါသည်',
                                text: response.message
                            }).then(() => {
                                location.reload();
                            });
                        }

                    },
                    error: function(xhr) {
                        alert('Something went wrong');
                    }
                });

            });

        });
    </script>
@endsection
