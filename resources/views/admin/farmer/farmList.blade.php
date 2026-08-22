@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">စိုက်ခင်းမြေစာရင်း</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">စိုက်ခင်းမြေစာရင်း</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            @forelse ($farmList as $farm)
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="farm-profile-card"> {{-- ========================= Farm Image ========================== --}} <div class="farm-image-wrapper"> <img
                                src="{{ asset('FarmerImages/' . $farm->image) }}" class="farm-image" alt="Farm Image">
                            <div class="image-overlay"></div>
                            <div class="farm-image-badge"> <i class="ti ti-map-pin me-1"></i> {{ $farm->region }} </div>
                        </div> {{-- ========================= Farmer Header ========================== --}} <div class="farm-profile-header">
                            <div class="farmer-avatar"> <i class="ti ti-user"></i> </div>
                            <div class="farmer-title">
                                <h5> {{ $farm->name }} </h5> <span> စိုက်ခင်းမြေအသေးစိတ် </span>
                            </div>
                        </div> {{-- ========================= Farm Information ========================== --}} <div class="farm-info-section"> {{-- Farm Size --}} <div
                                class="farm-info-box">
                                <div class="farm-info-icon size-icon"> <i class="ti ti-ruler-2"></i> </div>
                                <div> <span> စိုက်ခင်းဧရိယာ </span> <strong> {{ $farm->farm_size_acre }} ဧက </strong> </div>
                            </div> {{-- Region --}} <div class="farm-info-box">
                                <div class="farm-info-icon region-icon"> <i class="ti ti-map"></i> </div>
                                <div> <span> တိုင်းဒေသကြီး / ပြည်နယ် </span> <strong> {{ $farm->region }} </strong> </div>
                            </div> {{-- Address --}} <div class="farm-info-box">
                                <div class="farm-info-icon address-icon"> <i class="ti ti-map-pin"></i> </div>
                                <div> <span> လိပ်စာ </span> <strong> {{ $farm->address }} </strong> </div>
                            </div> {{-- Location --}} <div class="farm-location">
                                <div class="location-title"> <i class="ti ti-current-location"></i> တည်နေရာ </div>
                                <div class="coordinates"> <span> <b>Lat:</b> {{ $farm->latitude }}° N </span> <span>
                                        <b>Long:</b> {{ $farm->longitude }}° E </span> </div>
                            </div>
                        </div> {{-- ========================= Buttons ========================== --}} <div class="farm-actions"> {{-- Crop List --}} <a
                                href="{{ route('farmer#farmerCropList', [$farm->id, $farm->user_id]) }}"
                                class="farm-btn crop-btn"> <i class="ti ti-plant me-1"></i> <span> သီးနှံများ </span> <i
                                    class="ti ti-arrow-right btn-arrow"></i> </a> {{-- Farmer Payment Method --}} <a
                                href="{{ route('farmer#paymentMethod' , $farm->user_id) }}"
                                class="farm-btn payment-method-btn"> <i class="ti ti-wallet me-1"></i> <span>
                                    ငွေလက်ခံအကောင့် </span> <i class="ti ti-arrow-right btn-arrow"></i> </a> </div>
                    </div>
            </div> @empty {{-- ========================= Empty State ========================== --}} <div class="col-12">
                    <div class="farm-empty-state">
                        <div class="empty-farm-icon"> <i class="ti ti-building-community"></i> </div>
                        <h5> စိုက်ခင်းမြေအချက်အလက် မရှိသေးပါ </h5>
                        <p> လက်ရှိတွင် တောင်သူ၏ စိုက်ခင်းမြေအချက်အလက် မရှိသေးပါ။ </p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
@endsection
