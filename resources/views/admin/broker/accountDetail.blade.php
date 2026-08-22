@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">အ၀ယ်ဒိုင်အသေးစိတ်အချက်အလက်</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('broker#accountList') }}">အ၀ယ်ဒိုင်စာရင်း</a></li>
                            <li class="breadcrumb-item" aria-current="page">အ၀ယ်ဒိုင်အသေးစိတ်အချက်အလက်</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid station-detail-wrapper"> {{-- Page Header --}} <div
                class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <h4 class="mb-1 fw-bold"> <i class="ti ti-building-store me-2 text-primary"></i> အဝယ်ဒိုင် အသေးစိတ်
                    </h4>
                    <p class="text-muted mb-0"> အဝယ်ဒိုင်၏ ကိုယ်ရေးနှင့် လုပ်ငန်းဆိုင်ရာ အချက်အလက်များ </p>
                </div>
                {{-- <a href="{{ url()->previous() }}" class="btn btn-light border back-btn"> <i
                        class="ti ti-arrow-left me-1"></i> နောက်သို့ </a> --}}
            </div>
            @if ($accountDetail->isNotEmpty())
                @php $station = $accountDetail->first(); @endphp {{-- ================= PROFILE ================= --}} <div class="card station-profile-card mb-4">
                    <div class="card-body p-4 position-relative">
                        <div class="row align-items-center"> {{-- Profile --}} <div class="col-auto">
                                @if ($station->profile_image)
                                    <img src="{{ asset('storage/' . $station->profile_image) }}" alt="Profile"
                                        class="station-profile-img">
                                @else
                                    <div class="profile-placeholder"> <i class="ti ti-user"></i> </div>
                                @endif
                            </div> {{-- User Info --}} <div class="col">
                                <div class="d-flex align-items-center flex-wrap gap-2">
                                    <h3 class="station-name mb-0"> {{ $station->name }} </h3>
                                    @if ($station->status == 'active')
                                        <span class="status-badge status-active"> <i class="ti ti-circle-check"></i>
                                            ဖွင့်ထားသည် </span>
                                    @else
                                        <span class="status-badge status-inactive"> <i class="ti ti-circle-x"></i>
                                            ပိတ်ထားသည် </span>
                                        @endif
                                </div>
                                <div class="station-email mt-2"> <i class="ti ti-mail me-1"></i> {{ $station->email }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div> {{-- ================= INFORMATION ================= --}} <div class="row g-4"> {{-- Personal Information --}} <div class="col-12 col-lg-6">
                        <div class="card info-card delay-1">
                            <div class="info-card-header">
                                <div class="d-flex align-items-center"> <span class="section-icon icon-blue"> <i
                                            class="ti ti-user"></i> </span>
                                    <h5> ကိုယ်ရေးအချက်အလက် </h5>
                                </div>
                            </div>
                            <div class="info-card-body">
                                <div class="info-item"> <span class="info-label"> အမည် </span> <span class="info-value">
                                        {{ $station->name ?? '-' }} </span> </div>
                                <div class="info-item"> <span class="info-label"> အီးမေးလ် </span> <span class="info-value">
                                        {{ $station->email ?? '-' }} </span> </div>
                                <div class="info-item"> <span class="info-label"> ဖုန်းနံပါတ် </span> <span
                                        class="info-value"> {{ $station->phone == '' ? 'မရှိပါ' : '-' }} </span> </div>
                            </div>
                        </div>
                    </div> {{-- Station Information --}} <div class="col-12 col-lg-6">
                        <div class="card info-card delay-2">
                            <div class="info-card-header">
                                <div class="d-flex align-items-center"> <span class="section-icon icon-green"> <i
                                            class="ti ti-building-store"></i> </span>
                                    <h5> အဝယ်ဒိုင်အချက်အလက် </h5>
                                </div>
                            </div>
                            <div class="info-card-body">
                                <div class="station-highlight">
                                    <h4> <i class="ti ti-building-store me-1"></i> {{ $station->station_name ?? '-' }} </h4>
                                    <p> အဝယ်ဒိုင်အမည် </p>
                                </div>
                                <div class="info-item"> <span class="info-label"> လိုင်စင်နံပါတ် </span> <span
                                        class="info-value"> {{ $station->license_no ?? '-' }} </span> </div>
                                <div class="info-item"> <span class="info-label"> အခြေအနေ </span> <span class="info-value">
                                        @if ($station->status == 'active')
                                            <span class="text-success"> <i class="ti ti-circle-check me-1"></i> ဖွင့်ထားသည်
                                            </span>
                                        @else
                                            <span class="text-danger"> <i class="ti ti-circle-x me-1"></i> ပိတ်ထားသည်
                                            </span>
                                        @endif
                                    </span> </div>
                            </div>
                        </div>
                    </div> {{-- Address --}} <div class="col-12">
                        <div class="card info-card delay-3">
                            <div class="info-card-header">
                                <div class="d-flex align-items-center"> <span class="section-icon icon-orange"> <i
                                            class="ti ti-map-pin"></i> </span>
                                    <h5> လိပ်စာအချက်အလက် </h5>
                                </div>
                            </div>
                            <div class="info-card-body">
                                <div class="row g-3">
                                    <div class="col-12 col-md-4">
                                        <div class="info-item"> <span class="info-label"> တိုင်းဒေသကြီး / ပြည်နယ် </span>
                                            <span class="info-value"> {{ $station->address ?? '-' }} </span> </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="info-item"> <span class="info-label"> မြို့ </span> <span
                                                class="info-value"> {{ $station->city ?? '-' }} </span> </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <div class="info-item"> <span class="info-label"> မြို့နယ် </span> <span
                                                class="info-value"> {{ $station->township ?? '-' }} </span> </div>
                                    </div>
                                    <div class="col-12">
                                        <div class="info-item"> <span class="info-label"> လိပ်စာ </span> <span
                                                class="info-value"> {{ $station->address ?? '-' }} </span> </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                {{-- Empty State --}} <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body text-center py-5">
                        <div class="mb-3"> <i class="ti ti-user-off" style="font-size: 65px; color:#94a3b8;"></i>
                        </div>
                        <h5 class="fw-bold"> အဝယ်ဒိုင်အချက်အလက် မတွေ့ရှိပါ </h5>
                        <p class="text-muted mb-0"> ပြသရန် အဝယ်ဒိုင်အချက်အလက် မရှိသေးပါ။ </p>
                    </div>
                </div>
            @endif
        </div>

    </div>
@endsection
