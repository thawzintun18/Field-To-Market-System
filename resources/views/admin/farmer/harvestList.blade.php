@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">ရိတ်သိမ်းစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#farmList', $user_id) }}">စိုက်ခင်းမြေစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">ရိတ်သိမ်းစာရင်း</li>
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
                <a href="{{ route('farmer#harvestList', [$farmer_id , $user_id]) }}" class="nav-link-item {{ request()->routeIs('farmer#harvestList') ? 'active' : '' }}">

                    <i class="ti ti-basket me-1"></i>
                    ရိတ်သိမ်းစာရင်း

                </a>


                {{-- Crop Expense --}}
                <a href="{{ route('farmer#cropExpenseList' , [$farmer_id , $user_id]) }}" class="nav-link-item">

                    <i class="ti ti-wallet me-1"></i>
                    စိုက်ပျိုးစရိတ်

                </a>


                {{-- Purchase Request --}}
                <a href="{{ route('farmer#purchaseRequestList' , [$farmer_id , $user_id]) }}" class="nav-link-item">

                    <i class="ti ti-file-invoice me-1"></i>
                    ဝယ်ယူတောင်းဆိုမှု

                </a>

            </div>

            <div class="harvest-section my-4">

                <div class="row g-4">

                    @forelse ($harvestList as $item)
                        <div class="col-12 col-md-6 col-lg-4">

                            <div class="harvest-card">

                                {{-- Top Header --}}
                                <div class="harvest-card-top">

                                    <div class="harvest-icon">

                                        <i class="ti ti-basket"></i>

                                    </div>

                                    <div class="harvest-date">

                                        <i class="ti ti-calendar-event me-1"></i>

                                        {{ $item->harvest_date }}

                                    </div>

                                </div>


                                {{-- Card Body --}}
                                <div class="harvest-card-body">

                                    {{-- Crop --}}
                                    <div class="harvest-title">
                                        {{ $item->farm_size_acre }}ဧကတွင် စိုက်ပျိုးထားသော <br>
                                        {{ $item->crop_name }}သီးနှံ

                                    </div>

                                    <div class="harvest-farmer">

                                        <i class="ti ti-user me-1"></i>

                                        {{ $item->farmer_name }}

                                    </div>


                                    {{-- Quantity Box --}}
                                    <div class="harvest-quantity-box">

                                        <div class="quantity-icon">

                                            <i class="ti ti-scale"></i>

                                        </div>

                                        <div>

                                            <small>
                                                ရိတ်သိမ်းပမာဏ
                                            </small>

                                            <h4>

                                                {{ $item->quantity }}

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

                                            </h4>

                                        </div>

                                    </div>


                                    {{-- Notes --}}
                                    @if ($item->notes)
                                        <div class="harvest-notes">

                                            <i class="ti ti-notes me-1"></i>

                                            {{ $item->notes }}

                                        </div>
                                    @endif


                                    {{-- Button --}}
                                    {{-- <a href="" class="harvest-detail-btn">

                                        အသေးစိတ်ကြည့်ရန်

                                        <i class="ti ti-arrow-up-right ms-1"></i>

                                    </a> --}}

                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <div class="empty-harvest">

                                {{-- <div class="empty-icon">

                                    <i class="ti ti-basket-off"></i>

                                </div> --}}

                                <h5>
                                    ရိတ်သိမ်းစာရင်း မရှိသေးပါ
                                </h5>

                                <p>
                                    ဤသီးနှံအတွက် ရိတ်သိမ်းမှတ်တမ်း မတွေ့ရှိပါ။
                                </p>

                            </div>

                        </div>
                    @endforelse

                </div>

            </div>

        </div>
    </div>
@endsection
