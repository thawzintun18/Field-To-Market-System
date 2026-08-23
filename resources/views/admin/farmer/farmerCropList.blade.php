@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">စိုက်ပျိုးထားသော သီးနှံစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item"><a
                                    href="{{ route('farmer#farmList', $user_id) }}">စိုက်ခင်းမြေစာရင်း</a>
                            </li>
                            <li class="breadcrumb-item" aria-current="page">စိုက်ပျိုးထားသော သီးနှံစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="crop-nav-wrapper">

            <div class="crop-nav">

                {{-- Crop List --}}
                <a href=" {{ route('farmer#farmerCropList', [$farmer_id, $user_id]) }} "
                    class="nav-link-item {{ request()->routeIs('farmer#farmerCropList') ? 'active' : '' }}">

                    <i class="ti ti-seeding me-1"></i>
                    သီးနှံစာရင်း

                </a>


                {{-- Harvest --}}
                <a href=" {{ route('farmer#harvestList', [$farmer_id, $user_id]) }} " class="nav-link-item">

                    <i class="ti ti-basket me-1"></i>
                    ရိတ်သိမ်းစာရင်း

                </a>


                {{-- Crop Expense --}}
                <a href="{{ route('farmer#cropExpenseList', [$farmer_id, $user_id]) }}" class="nav-link-item">

                    <i class="ti ti-wallet me-1"></i>
                    စိုက်ပျိုးစရိတ်

                </a>


                {{-- Purchase Request --}}
                <a href="{{ route('farmer#purchaseRequestList', [$farmer_id, $user_id]) }}" class="nav-link-item">

                    <i class="ti ti-file-invoice me-1"></i>
                    ဝယ်ယူတောင်းဆိုမှု

                </a>

            </div>

            <div id="crop-section" class="crop-section my-3 active">

                <div class="row g-4">
                    @forelse ($farmerCropList as $item)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="crop-card"> <!-- Card Header -->
                                <div class="crop-card-header">
                                    <div class="crop-icon"> <i class="ti ti-seeding"></i> </div>
                                    <div class="crop-name text-white"> {{ $item->farm_size_acre }}ဧကတွင် စိုက်ပျိုးထားသော
                                        <br>
                                        {{ $item->crop_name }}သီးနှံ
                                    </div>
                                    <div class="farmer-name text-white"> <i class="ti ti-user me-1"></i>
                                        {{ $item->name }} </div>
                                </div> <!-- Card Body -->
                                <div class="crop-card-body">
                                    <div class="crop-info"> <span class="crop-info-label text-white"> စုစုပေါင်းအထွက်နှုန်း
                                        </span>
                                        <span class="crop-info-value text-white"> {{ $item->total_quantity }} @if ($item->unit == 'basket')
                                                တင်း
                                            @elseif ($item->unit == 'viss')
                                                ပိဿာ
                                            @elseif ($item->unit == 'kg')
                                                ကီလိုဂရမ်
                                            @elseif ($item->unit == 'ton')
                                                တန်
                                            @endif </span>
                                    </div>
                                    <div class="crop-info"> <span class="crop-info-label text-white"> စိုက်ပျိုးသည့်ရက်
                                        </span> <span class="crop-info-value text-white"> {{ $item->planting_date }}
                                        </span> </div>
                                    <div class="crop-info"> <span class="crop-info-label text-white"> ခန့်မှန်းရိတ်သိမ်းရက်
                                        </span>
                                        <span class="crop-info-value text-white"> {{ $item->estimated_harvest_date }}
                                        </span>
                                    </div>
                                    <div class="crop-info"> <span class="crop-info-label text-white"> အခြေအနေ </span> <span
                                            class="crop-status">
                                            @if ($item->status == 'PLANTED')
                                                စိုက်ပြီး
                                            @elseif ($item->status == 'GROWING')
                                                ကြီးထွားနေဆဲ
                                            @elseif ($item->status == 'HARVESTED')
                                                ရိတ်သိမ်းပြီး
                                            @elseif ($item->status == 'READY_TO_SELL')
                                                ဝယ်လို့ရပြီ
                                            @elseif ($item->status == 'SOLD')
                                                ရောင်းပြီး
                                            @elseif ($item->status == 'CANCELLED')
                                                ပျက်စီး
                                            @endif
                                        </span> </div>
                                </div>
                            </div>
                    </div> @empty {{-- Data မရှိတဲ့အခါ --}} <div class="col-12">
                            <div class="empty-crop-state">
                                <div class="empty-crop-icon"> <i class="ti ti-seeding-off"></i> </div>
                                <h5> သီးနှံစာရင်း မရှိသေးပါ </h5>
                                <p> လက်ရှိတွင် စိုက်ပျိုးထားသော သီးနှံစာရင်း မရှိသေးပါ။ </p>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>

        </div>
    </div>
@endsection
