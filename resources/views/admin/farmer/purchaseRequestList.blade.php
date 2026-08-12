@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ဝယ်ယူတောင်းဆိုမှုစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#farmList', $user_id) }}">စိုက်ခင်းမြေစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">ဝယ်ယူတောင်းဆိုမှုစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="crop-nav-wrapper">

            <div class="crop-nav">

                {{-- Crop List --}}
                <a href="{{ route('farmer#farmerCropList', [$farmer_id , $user_id]) }}" class="nav-link-item ">

                    <i class="ti ti-seeding me-1"></i>
                    သီးနှံစာရင်း

                </a>


                {{-- Harvest --}}
                <a href="{{ route('farmer#harvestList', [$farmer_id , $user_id]) }}" class="nav-link-item">

                    <i class="ti ti-basket me-1"></i>
                    ရိတ်သိမ်းစာရင်း

                </a>


                {{-- Crop Expense --}}
                <a href="{{ route('farmer#cropExpenseList', [$farmer_id , $user_id]) }}"
                    class="nav-link-item {{ request()->routeIs('farmer#cropExpenseList') ? 'active' : '' }}">

                    <i class="ti ti-wallet me-1"></i>
                    စိုက်ပျိုးစရိတ်

                </a>


                {{-- Purchase Request --}}
                <a href="{{ route('farmer#purchaseRequestList', [$farmer_id , $user_id]) }}"
                    class="nav-link-item {{ request()->routeIs('farmer#purchaseRequestList') ? 'active' : '' }}">

                    <i class="ti ti-file-invoice me-1"></i>
                    ဝယ်ယူတောင်းဆိုမှု

                </a>

            </div>

            {{-- Purchase Request Cards --}}
            <div class="container-fluid px-0">
                <div class="row g-4">

                    @forelse ($purchaseRequestList as $item)
                        <div class="col-12 col-md-6 col-lg-4">

                            <div class="purchase-request-card">

                                {{-- Top Section --}}
                                <div class="purchase-card-top">

                                    <div class="crop-icon">
                                        <i class="ti ti-plant-2"></i>
                                    </div>

                                    <div class="flex-grow-1 ms-3">

                                        <h5 class="crop-title mb-1">
                                            {{ $item->crop_name }}
                                        </h5>

                                        <span class="request-id">
                                            Request #{{ $item->id }}
                                        </span>

                                    </div>

                                    @php
                                        $statusClass = match ($item->status) {
                                            'PENDING' => 'status-pending',
                                            'ACCEPTED' => 'status-accepted',
                                            'REJECTED' => 'status-rejected',
                                            'CANCELLED' => 'status-cancelled',
                                            default => 'status-default',
                                        };

                                        $statusText = match ($item->status) {
                                            'PENDING' => 'စောင့်ဆိုင်းနေသည်',
                                            'ACCEPTED' => 'လက်ခံပြီး',
                                            'REJECTED' => 'ငြင်းပယ်ပြီး',
                                            'CANCELLED' => 'ပယ်ဖျက်ပြီး',
                                            default => $item->status,
                                        };
                                    @endphp

                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $statusText }}
                                    </span>

                                </div>


                                {{-- Buying Station --}}
                                <div class="station-box">

                                    <div class="station-icon">
                                        <i class="ti ti-building-store"></i>
                                    </div>

                                    <div>
                                        <small>အ၀ယ်ဒိုင်အမည်</small>
                                        <h6 class="mb-0">
                                            {{ $item->station_name ?? 'မသိရှိပါ' }}
                                        </h6>
                                    </div>

                                </div>


                                {{-- Information --}}
                                <div class="info-grid">

                                    <div class="info-item d-block">
                                        <span class="info-label">
                                            <i class="ti ti-user"></i>
                                            တောင်သူ
                                        </span>

                                        <strong>
                                            {{ $item->name }}
                                        </strong>
                                    </div>


                                    <div class="info-item d-block">
                                        <span class="info-label">
                                            <i class="ti ti-map"></i>
                                            လယ်ယာဧရိယာ
                                        </span>

                                        <strong class=" py-2">
                                            {{ $item->farm_size_acre }} ဧက
                                        </strong>
                                    </div>


                                    <div class="info-item d-block">
                                        <span class="info-label">
                                            <i class="ti ti-package"></i>
                                            တောင်းဆိုပမာဏ
                                        </span>

                                        <strong class=" py-2">
                                            {{ $item->requested_quantity }}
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
                                        </strong>
                                    </div>


                                    <div class="info-item d-block">
                                        <span class="info-label">
                                            <i class="ti ti-scale"></i>
                                            ကျန်ရှိသောပမာဏ
                                        </span>

                                        <strong>
                                            {{ $item->total_quantity }}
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
                                        </strong>
                                    </div>

                                </div>


                                {{-- Price --}}
                                <div class="price-section">

                                    <div>
                                        <small>ကမ်းလှမ်းဈေးနှုန်း</small>

                                        <div class="price">
                                            {{ $item->offered_price }}
                                            <span>ကျပ်</span>
                                        </div>
                                    </div>

                                    <div class="price-icon">
                                        <i class="ti ti-currency-dollar"></i>
                                    </div>

                                </div>


                                {{-- Buttons --}}
                                <div class="card-actions">

                                    {{-- Purchase List --}}
                                    <a href="{{ route('farmer#purchaseList' , [ $farmer_id , $item->id , $user_id]) }}" class="btn purchase-list-btn">

                                        <i class="ti ti-shopping-cart me-1"></i>
                                        ဝယ်ယူမှုစာရင်း

                                    </a>

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="empty-state">

                                {{-- <div class="empty-icon">
                                    <i class="ti ti-package-off"></i>
                                </div> --}}

                                <h5>ဝယ်ယူရန် တောင်းဆိုချက်များ မရှိသေးပါ</h5>

                                <p class="mb-0">
                                    လက်ရှိတွင် Purchase Request စာရင်းမရှိသေးပါ။
                                </p>

                            </div>

                        </div>
                    @endforelse

                </div>
            </div>

        </div>
    </div>
@endsection
