@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ငွေတောင်းခံလွှာစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('broker#buyerOrderList', [$user_id, $broker_id]) }}">ဝယ်ယူသူအော်ဒါစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">ငွေတောင်းခံလွှာစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="invoice-list-section">

            {{-- ============================ PAGE HEADER ============================= --}}
            <div class="invoice-page-header mb-4">
                <div>
                    <h4 class="mb-1">
                        <i class="ti ti-file-invoice me-2"></i>
                        ငွေတောင်းခံလွှာစာရင်း
                    </h4>

                    <p class="mb-0">
                        အဝယ်ဒိုင်မှ ကုမ္ပဏီထံသို့ ငွေပေးချေရန် ထုတ်ပေးထားသော
                        ငွေတောင်းခံလွှာများကို ကြည့်ရှုနိုင်ပါသည်။
                    </p>
                </div>
            </div>


            {{-- ============================ INVOICE CARDS ============================= --}}
            <div class="row g-4">

                @forelse ($invoiceList as $item)
                    <div class="col-12 col-xl-6">

                        <div class="invoice-card">

                            {{-- ============================ HEADER ============================= --}}
                            <div class="invoice-card-header">

                                <div class="d-flex align-items-center gap-3">

                                    <div class="invoice-icon">
                                        <i class="ti ti-file-invoice"></i>
                                    </div>

                                    <div class="invoice-header-info">

                                        <div class="invoice-number-label">
                                            Invoice No
                                        </div>

                                        <div class="invoice-number">
                                            {{ $item->invoice_no ?? '-' }}
                                        </div>

                                    </div>

                                </div>


                                {{-- STATUS --}}
                                <div>
                                    @if ($item->status == 'pending')
                                        <span class="invoice-status invoice-status-pending">
                                            <i class="ti ti-clock"></i>
                                            Invoice ထုတ်ပြီး
                                        </span>
                                    @elseif ($item->status == 'partial_paid')
                                        <span class="invoice-status invoice-status-partial">
                                            <i class="ti ti-chart-donut"></i>
                                            တစ်စိတ်တစ်ပိုင်းပေးပြီး
                                        </span>
                                    @elseif ($item->status == 'paid')
                                        <span class="invoice-status invoice-status-paid">
                                            <i class="ti ti-circle-check"></i>
                                            အပြည့်ပေးပြီး
                                        </span>
                                    @else
                                        <span class="invoice-status invoice-status-pending">
                                            {{ $item->status ?? '-' }}
                                        </span>
                                    @endif
                                </div>

                            </div>


                            {{-- ============================ BUYER ============================= --}}
                            <div class="invoice-buyer-box">

                                <div class="buyer-icon">
                                    <i class="ti ti-building-store"></i>
                                </div>

                                <div class="buyer-content">

                                    <div class="buyer-label">
                                        ကုမ္ပဏီ
                                    </div>

                                    <div class="buyer-name">
                                        {{ $item->business_name ?? '-' }}
                                    </div>

                                </div>

                            </div>


                            {{-- ============================ TOTAL AMOUNT ============================= --}}
                            <div class="invoice-amount-box">

                                <div class="amount-label">
                                    ပေးချေရမည့် စုစုပေါင်းငွေ
                                </div>

                                <div class="amount-value">
                                    {{ $item->total_amount ?? 0 }}

                                    <span class="amount-unit">
                                        ကျပ်
                                    </span>
                                </div>

                            </div>


                            {{-- ============================ ORDER INFORMATION ============================= --}}
                            <div class="invoice-info-grid">

                                {{-- Quantity --}}
                                <div class="invoice-info-item">

                                    <div class="invoice-info-icon">
                                        <i class="ti ti-plant-2"></i>
                                    </div>

                                    <div>
                                        <div class="invoice-info-label">
                                            ၀ယ်ယူလိုသည့်သီးနှံ
                                        </div>

                                        <div class="invoice-info-value">
                                            {{ $item->crop_name ?? '-' }}
                                        </div>
                                    </div>



                                </div>


                                {{-- Unit Price --}}
                                <div class="invoice-info-item">

                                    <div class="invoice-info-icon">
                                        <i class="ti ti-scale"></i>
                                    </div>

                                    <div>
                                        <div class="invoice-info-label">
                                            လိုအပ်သောပမာဏ
                                        </div>

                                        <div class="invoice-info-value">
                                            {{ $item->quantity_required ?? '0' }}
                                            @if ($item->unit == 'basket')
                                                တင်း
                                            @elseif ($item->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($item->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($item->unit == 'ton')
                                                တန်
                                            @else
                                                {{ $item->unit }}
                                            @endif
                                        </div>
                                    </div>



                                </div>


                                {{-- Quality --}}
                                <div class="invoice-info-item">

                                    <div class="invoice-info-icon">
                                        <i class="ti ti-currency-dollar"></i>
                                    </div>

                                    <div>
                                        <div class="invoice-info-label">
                                            တစ်ယူနစ်ဈေးနှုန်း
                                        </div>

                                        <div class="invoice-info-value">
                                            {{ $item->unit_price ?? 0 }}
                                            ကျပ်
                                        </div>
                                    </div>



                                </div>


                                {{-- Invoice Date --}}
                                <div class="invoice-info-item">

                                    <div class="invoice-info-icon">
                                        <i class="ti ti-award"></i>
                                    </div>

                                    <div>
                                        <div class="invoice-info-label">
                                            အရည်အသွေးလိုအပ်ချက်
                                        </div>

                                        <div class="invoice-info-value">
                                            Grade{{ $item->quality_requirement ?? '-' }}
                                        </div>
                                    </div>

                                </div>

                            </div>


                            {{-- ============================ DATES ============================= --}}
                            <div class="invoice-dates">

                                <div class="invoice-date-row">

                                    <span class="invoice-date-label">
                                        <i class="ti ti-calendar-plus me-1"></i>
                                        Invoice ထုတ်သည့်ရက်
                                    </span>

                                    <span class="invoice-date-value">
                                        {{ $item->issued_at ?? '-' }}
                                    </span>

                                </div>


                                <div class="invoice-date-row">

                                    <span class="invoice-date-label">
                                        <i class="ti ti-calendar-due me-1"></i>
                                        လိုအပ်သည့်ရက်
                                    </span>

                                    <span class="invoice-date-value">
                                        {{ $item->needed_by_date ?? '-' }}
                                    </span>

                                </div>

                            </div>


                            {{-- ============================ PAYMENT BUTTON ============================= --}}
                            <div class="invoice-action">

                                <a href="{{ route('broker#brokerPaymentList', [$user_id, $broker_id, $item->id]) }}"
                                    class="invoice-payment-btn">

                                    <i class="ti ti-credit-card-pay"></i>

                                    <span>
                                        ကုမ္ပဏီမှ ငွေပေးချေထားမှုများ ကြည့်ရန်
                                    </span>

                                    <i class="ti ti-arrow-right ms-auto"></i>

                                </a>

                            </div>

                        </div>

                    </div>


                @empty

                    {{-- ============================ EMPTY STATE ============================= --}}
                    <div class="col-12">

                        <div class="invoice-empty">

                            <div class="invoice-empty-icon">
                                <i class="ti ti-file-invoice"></i>
                            </div>

                            <h5>
                                ငွေတောင်းခံလွှာ မရှိသေးပါ
                            </h5>

                            <p>
                                လက်ရှိ Buyer Order အတွက်
                                ငွေတောင်းခံလွှာ ထုတ်ထားခြင်း မရှိသေးပါ။
                            </p>

                        </div>

                    </div>
                @endforelse

            </div>

        </div>

    </div>
@endsection
