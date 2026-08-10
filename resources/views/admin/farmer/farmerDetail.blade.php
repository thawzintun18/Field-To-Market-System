@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">တောင်သူအသေးစိတ်အချက်အလက်</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('farmer#accountList') }}">တောင်သူစာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">တောင်သူအသေးစိတ်အချက်အလက်</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="farmer-detail-wrapper">

            <div class="container-fluid">

                @if ($farmerDetail)
                    <div class="farmer-profile-card">

                        <!-- Background Decorations -->
                        <div class="profile-circle circle-one"></div>
                        <div class="profile-circle circle-two"></div>

                        <div class="row g-0">

                            <!-- LEFT PROFILE SECTION -->
                            <div class="col-lg-4">

                                <div class="profile-section">

                                    <div class="profile-image-wrapper">

                                        {{-- @if ($farmerDetail->profile) --}}
                                            <img src="{{ $farmerDetail->profile == null ? asset('Image/default.jpg') : asset('FarmerAccImg/' . $farmerDetail->profile) }}" alt="Farmer Profile"
                                                class="farmer-profile-image">
                                        {{-- @else
                                            <div class="default-profile">
                                                <i class="ti ti-user"></i>
                                            </div>
                                        @endif --}}

                                        <span class="profile-status">
                                            <i class="ti ti-check"></i>
                                        </span>

                                    </div>

                                    <h2 class="farmer-name">
                                        {{ $farmerDetail->name }}
                                    </h2>

                                    <span class="farmer-role">
                                        <i class="ti ti-leaf me-1"></i>
                                        တောင်သူ
                                    </span>

                                    <p class="profile-description">
                                        Field To Market System အတွင်း
                                        စိုက်ပျိုးထုတ်လုပ်သူ တောင်သူအဖြစ်
                                        မှတ်ပုံတင်ထားသူ
                                    </p>

                                </div>

                            </div>


                            <!-- RIGHT INFORMATION SECTION -->
                            <div class="col-lg-8">

                                <div class="farmer-info-section">

                                    <div class="section-heading">

                                        <div class="heading-icon">
                                            <i class="ti ti-user-circle"></i>
                                        </div>

                                        <div>
                                            <h4>တောင်သူအချက်အလက်</h4>
                                            <p>Farmer Information</p>
                                        </div>

                                    </div>


                                    <div class="row g-3">

                                        <!-- Name -->
                                        <div class="col-md-6">

                                            <div class="info-item">

                                                <div class="info-icon name-icon">
                                                    <i class="ti ti-user"></i>
                                                </div>

                                                <div class="info-content">
                                                    <span>တောင်သူအမည်</span>
                                                    <strong>
                                                        {{ $farmerDetail->name ?? 'မရှိပါ' }}
                                                    </strong>
                                                </div>

                                            </div>

                                        </div>


                                        <!-- Phone -->
                                        <div class="col-md-6">

                                            <div class="info-item">

                                                <div class="info-icon phone-icon">
                                                    <i class="ti ti-phone"></i>
                                                </div>

                                                <div class="info-content">
                                                    <span>ဖုန်းနံပါတ်</span>
                                                    <strong>
                                                        {{ $farmerDetail->phone == '' ? 'မရှိပါ' : $farmerDetail->phone }}
                                                    </strong>
                                                </div>

                                            </div>

                                        </div>


                                        <!-- Email -->
                                        <div class="col-md-6">

                                            <div class="info-item">

                                                <div class="info-icon email-icon">
                                                    <i class="ti ti-mail"></i>
                                                </div>

                                                <div class="info-content">
                                                    <span>အီးမေးလ်</span>
                                                    <strong>
                                                        {{ $farmerDetail->email ?? 'မရှိပါ' }}
                                                    </strong>
                                                </div>

                                            </div>

                                        </div>


                                        <!-- Address -->
                                        <div class="col-md-6">

                                            <div class="info-item">

                                                <div class="info-icon address-icon">
                                                    <i class="ti ti-map-pin"></i>
                                                </div>

                                                <div class="info-content">
                                                    <span>လိပ်စာ</span>
                                                    <strong>
                                                        {{ $farmerDetail->address ?? 'မရှိပါ' }}
                                                    </strong>
                                                </div>

                                            </div>

                                        </div>

                                    </div>


                                    <!-- Bottom Welcome Card -->

                                    <div class="farmer-bottom-card">

                                        <div class="bottom-icon">
                                            <i class="ti ti-plant-2"></i>
                                        </div>

                                        <div>
                                            <h5>တောင်သူအကောင့်</h5>
                                            <p>
                                                သီးနှံစိုက်ပျိုးမှု၊ ရိတ်သိမ်းမှုနှင့်
                                                သီးနှံရောင်းချမှုများကို စီမံခန့်ခွဲနိုင်ပါသည်။
                                            </p>
                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>
                @else
                    <div class="empty-farmer">

                        <div class="empty-icon">
                            <i class="ti ti-user-off"></i>
                        </div>

                        <h4>တောင်သူအချက်အလက် မတွေ့ပါ</h4>

                        <p>
                            ရှာဖွေထားသော တောင်သူအချက်အလက်ကို
                            ရှာမတွေ့ပါ။
                        </p>

                    </div>
                @endif

            </div>

        </div>
    </div>
@endsection
