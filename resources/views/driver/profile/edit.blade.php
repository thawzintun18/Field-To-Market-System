@extends('driver.layouts.main')
@section('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />

    <style>
        #map {
            width: 100%;
            height: 430px;
            border-radius: 18px;
            overflow: hidden;
        }

        .location-map-wrapper {
            position: relative;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .map-overlay {
            position: absolute;
            z-index: 1000;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, .95);
            padding: 10px 15px;
            border-radius: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .12);
            font-size: 14px;
        }

        .driver-photo-section {
            display: flex;
            align-items: center;
            gap: 25px;
            padding: 20px;
            background: #f8faf9;
            border: 1px solid #e4ebe6;
            border-radius: 18px;
        }

        .driver-photo-preview {
            width: 130px;
            height: 130px;
            flex-shrink: 0;
        }

        .driver-photo-preview img,
        .driver-photo-placeholder {
            width: 130px;
            height: 130px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 5px 20px rgba(0, 0, 0, .12);
        }

        .driver-photo-placeholder {
            display: flex;
            align-items: center;
            justify-content: center;
            background: #e8f5ec;
            color: #198754;
            font-size: 45px;
        }

        .driver-photo-info {
            flex: 1;
        }

        @media (max-width: 576px) {

            .driver-photo-section {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

        }
    </style>
@endsection
@section('content')

    <div class="container py-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

            <div>
                <h3 class="fw-bold mb-2">
                    <i class="fa-solid fa-user-pen text-success me-2"></i>
                    Profile အချက်အလက် ပြင်ဆင်ခြင်း
                </h3>

                <div class="d-flex align-items-center gap-2 text-muted">
                    <span>ပင်မစာမျက်နှာ</span>
                    <i class="fa-solid fa-angle-right"></i>
                    <span>Profile</span>
                    <i class="fa-solid fa-angle-right"></i>
                    <span class="text-success">
                        ပြင်ဆင်ခြင်း
                    </span>
                </div>
            </div>

            <a href="{{ route('driver#profile') }}" class="btn btn-outline-success rounded-pill px-4">
                <i class="fa-solid fa-arrow-left me-2"></i>
                နောက်သို့
            </a>

        </div>


        {{-- Validation Summary --}}
        @if ($errors->any())
            <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">

                <div class="fw-bold mb-2">
                    <i class="fa-solid fa-circle-exclamation me-2"></i>
                    အချက်အလက်များကို ပြန်လည်စစ်ဆေးပါ
                </div>

                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>
        @endif


        <form action="{{ route('driver#updateProfile') }}" method="POST" enctype="multipart/form-data">

            @csrf
            @method('PUT')


            {{-- ================= PERSONAL INFORMATION ================= --}}

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-transparent border-0 px-4 pt-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;">
                            <i class="fa-solid fa-user"></i>
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">
                                ကိုယ်ရေးအချက်အလက်
                            </h5>

                            <small class="text-muted">
                                သင့်ကိုယ်ရေးအချက်အလက်များကို ပြင်ဆင်နိုင်ပါသည်။
                            </small>
                        </div>

                    </div>

                </div>


                <div class="card-body p-4">

                    <div class="row g-3">

                        {{-- Driver Profile Photo --}}
                        <div class="col-md-12 mb-4">

                            <label class="form-label fw-semibold">
                                ယာဉ်မောင်းသူ ဓာတ်ပုံ
                            </label>

                            <div class="driver-photo-section">

                                {{-- Preview --}}
                                <div class="driver-photo-preview">

                                    @if ($user->profile && file_exists(public_path('DriverImages/' . $user->profile)))
                                        <img src="{{ asset('DriverImages/' . $user->profile) }}" id="driverPhotoPreview"
                                            class="rounded-circle" width="130" height="130" style="object-fit:cover;">
                                    @else
                                        {{-- <div id="driverPhotoPlaceholder">
                                            <i class="fa-solid fa-user"></i>
                                        </div> --}}
                                        <img src="{{ asset('default/profile.jpg') }}" id="driverPhotoPreview"
                                            class="rounded-circle" width="130" height="130" style="object-fit:cover;">
                                    @endif

                                    <input type="file" name="profile" id="profile"
                                        accept="image/jpeg,image/png,image/webp" onchange="previewDriverPhoto(event)">

                                </div>


                                {{-- Upload --}}
                                <div class="driver-photo-info">

                                    <h6 class="fw-bold mb-1">
                                        Profile ဓာတ်ပုံ
                                    </h6>

                                    <p class="text-muted small mb-3">
                                        သင့်ကိုယ်ပိုင်ဓာတ်ပုံကို ထည့်သွင်းပါ။
                                    </p>

                                    <label for="profile_image" class="btn btn-outline-success rounded-pill px-4">

                                        <i class="fa-solid fa-camera me-2"></i>

                                        ဓာတ်ပုံရွေးချယ်မည်

                                    </label>

                                    <input type="file" name="profile_image" id="profile_image"
                                        accept="image/jpeg,image/png,image/webp" class="d-none"
                                        onchange="previewDriverPhoto(event)">

                                    <div class="small text-muted mt-2">
                                        JPG, PNG, WEBP · အများဆုံး 5MB
                                    </div>

                                    @error('profile_image')
                                        <div class="text-danger small mt-2">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                </div>

                            </div>

                        </div>

                        {{-- name  --}}
                        <div class=" col-md-6">
                            <label class="form-label fw-semibold">
                                အမည်
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-user text-success"></i>
                                </span>
                                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                    class="form-control @error('name') is-invalid @enderror" placeholder="အမည် ထည့်သွင်းပါ">

                            </div>

                            @error('name')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class=" col-md-6">
                            <label class="form-label fw-semibold">
                                အမည်
                                <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-user text-success"></i>
                                </span>
                                <input type="text" name="email" value="{{ old('email', $user->email) }}"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="အမည် ထည့်သွင်းပါ">

                            </div>

                            @error('email')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                ဖုန်းနံပါတ်
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-phone text-success"></i>
                                </span>

                                <input type="text" name="phone" value="{{ old('phone', $driver->phone) }}"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="ဖုန်းနံပါတ် ထည့်သွင်းပါ">

                            </div>

                            @error('phone')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- DOB --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                မွေးသက္ကရာဇ်
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="date_of_birth"
                                value="{{ old('date_of_birth', optional($driver->date_of_birth)->format('Y-m-d') ?? $driver->date_of_birth) }}"
                                class="form-control @error('date_of_birth') is-invalid @enderror">

                            @error('date_of_birth')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Gender --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                လိင်
                                <span class="text-danger">*</span>
                            </label>

                            <select name="gender" class="form-select @error('gender') is-invalid @enderror">

                                <option value="">
                                    လိင် ရွေးချယ်ပါ
                                </option>

                                <option value="Male" {{ old('gender', $driver->gender) == 'Male' ? 'selected' : '' }}>
                                    အမျိုးသား
                                </option>

                                <option value="Female" {{ old('gender', $driver->gender) == 'Female' ? 'selected' : '' }}>
                                    အမျိုးသမီး
                                </option>

                            </select>

                            @error('gender')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- NRC --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                မှတ်ပုံတင်အမှတ်
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="nrc" value="{{ old('nrc', $driver->nrc) }}"
                                class="form-control @error('nrc') is-invalid @enderror" placeholder="မှတ်ပုံတင်အမှတ်">

                            @error('nrc')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Address --}}
                        <div class="col-md-12">

                            <label class="form-label fw-semibold">
                                လိပ်စာ
                                <span class="text-danger">*</span>
                            </label>

                            <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror"
                                placeholder="လိပ်စာ ထည့်သွင်းပါ">{{ old('address', $driver->address) }}</textarea>

                            @error('address')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Township --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                မြို့နယ်
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="township" value="{{ old('township', $driver->township) }}"
                                class="form-control @error('township') is-invalid @enderror" placeholder="မြို့နယ်">

                            @error('township')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- State --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                ပြည်နယ် / တိုင်းဒေသကြီး
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="state_region"
                                value="{{ old('state_region', $driver->state_region) }}"
                                class="form-control @error('state_region') is-invalid @enderror"
                                placeholder="ပြည်နယ် / တိုင်းဒေသကြီး">

                            @error('state_region')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>



            {{-- ================= LOCATION ================= --}}

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-transparent border-0 px-4 pt-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;">

                            <i class="fa-solid fa-location-dot"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                တည်နေရာအချက်အလက်
                            </h5>

                            <small class="text-muted">
                                Map ပေါ်တွင် သင့်တည်နေရာကို ရွေးချယ်ပါ။
                            </small>

                        </div>

                    </div>

                </div>


                <div class="card-body p-4">

                    <div class="row g-3">

                        {{-- Latitude --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Latitude
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-location-arrow text-success"></i>
                                </span>

                                <input type="text" name="latitude" id="latitude"
                                    value="{{ old('latitude', $driver->latitude) }}" class="form-control" readonly>

                            </div>

                        </div>


                        {{-- Longitude --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                Longitude
                            </label>

                            <div class="input-group">

                                <span class="input-group-text bg-light">
                                    <i class="fa-solid fa-location-arrow text-success"></i>
                                </span>

                                <input type="text" name="longitude" id="longitude"
                                    value="{{ old('longitude', $driver->longitude) }}" class="form-control" readonly>

                            </div>

                        </div>


                        {{-- Map --}}
                        <div class="col-12">

                            <div class="location-map-wrapper">

                                <div id="map"></div>

                                <div class="map-overlay">

                                    <i class="fa-solid fa-location-dot text-success me-2"></i>

                                    <span>
                                        Map ပေါ်တွင် နှိပ်ပြီး တည်နေရာပြောင်းလဲနိုင်ပါသည်။
                                    </span>

                                </div>

                            </div>

                            <div class="small text-muted mt-2">

                                <i class="fa-solid fa-circle-info me-1"></i>

                                Marker ကိုရွှေ့ခြင်း သို့မဟုတ် Map ကိုနှိပ်ခြင်းဖြင့်
                                Latitude / Longitude ကို အလိုအလျောက်တွက်ချက်ပေးပါမည်။

                            </div>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ================= LICENSE ================= --}}

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-transparent border-0 px-4 pt-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;">

                            <i class="fa-solid fa-id-card"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                ယာဉ်မောင်းလိုင်စင်အချက်အလက်
                            </h5>

                            <small class="text-muted">
                                ယာဉ်မောင်းလိုင်စင်ဆိုင်ရာ အချက်အလက်များ
                            </small>

                        </div>

                    </div>

                </div>


                <div class="card-body p-4">

                    <div class="row g-3">

                        {{-- License Number --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                ယာဉ်မောင်းလိုင်စင်အမှတ်
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="license_number"
                                value="{{ old('license_number', $driver->license_number) }}"
                                class="form-control @error('license_number') is-invalid @enderror"
                                placeholder="လိုင်စင်အမှတ်">

                            @error('license_number')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Expiry --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                လိုင်စင်သက်တမ်းကုန်ဆုံးရက်
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date" name="license_expiry"
                                value="{{ old('license_expiry', optional($driver->license_expiry)->format('Y-m-d') ?? $driver->license_expiry) }}"
                                class="form-control @error('license_expiry') is-invalid @enderror">

                            @error('license_expiry')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Experience --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                ယာဉ်မောင်းအတွေ့အကြုံ (နှစ်)
                                <span class="text-danger">*</span>
                            </label>

                            <input type="number" name="experience_year"
                                value="{{ old('experience_year', $driver->experience_year) }}" min="0"
                                max="70" class="form-control @error('experience_year') is-invalid @enderror"
                                placeholder="ဥပမာ - 5">

                            @error('experience_year')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>



            {{-- ================= VEHICLE ================= --}}

            <div class="card border-0 shadow-sm rounded-4 mb-4">

                <div class="card-header bg-transparent border-0 px-4 pt-4">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center"
                            style="width:48px;height:48px;">

                            <i class="fa-solid fa-truck"></i>

                        </div>

                        <div>

                            <h5 class="fw-bold mb-1">
                                ယာဉ်အချက်အလက်
                            </h5>

                            <small class="text-muted">
                                ပို့ဆောင်ရေးတွင် အသုံးပြုမည့် ယာဉ်အချက်အလက်
                            </small>

                        </div>

                    </div>

                </div>


                <div class="card-body p-4">

                    <div class="row g-3">

                        {{-- Current Image --}}
                        @if ($driver->vehicle_image)
                            <div class="col-md-12">

                                <label class="form-label fw-semibold">
                                    လက်ရှိယာဉ်ဓာတ်ပုံ
                                </label>

                                <div>
                                    <img src="{{ asset('DriverVehicle/' . $driver->vehicle_image) }}"
                                        class="rounded-4 border" style="width:220px;height:150px;object-fit:cover;"
                                        alt="Vehicle">

                                </div>

                            </div>
                        @endif
                        {{-- New Image --}}
                        <div class="col-md-12">

                            <label class="form-label fw-semibold">
                                ယာဉ်ဓာတ်ပုံ ပြောင်းလဲရန်
                            </label>

                            <input type="file" name="vehicle_image" accept="image/jpeg,image/png,image/webp"
                                class="form-control @error('vehicle_image') is-invalid @enderror"
                                onchange="previewVehicle(event)">

                            @error('vehicle_image')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            <div class="mt-3">

                                <img id="vehiclePreview" src=""
                                    style="display:none;width:220px;height:150px;object-fit:cover;"
                                    class="rounded-4 border">

                            </div>

                            <small class="text-muted">
                                JPG, PNG, WEBP — အများဆုံး 5MB
                            </small>

                        </div>


                        {{-- Vehicle Type --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                ယာဉ်အမျိုးအစား
                                <span class="text-danger">*</span>
                            </label>

                            <select name="vehicle_type" class="form-select @error('vehicle_type') is-invalid @enderror">

                                <option value="">
                                    ယာဉ်အမျိုးအစား ရွေးချယ်ပါ
                                </option>

                                <option value="Pickup"
                                    {{ old('vehicle_type', $driver->vehicle_type) == 'Pickup' ? 'selected' : '' }}>
                                    Pickup
                                </option>

                                <option value="Truck (6 Wheels)"
                                    {{ old('vehicle_type', $driver->vehicle_type) == 'Truck (6 Wheels)' ? 'selected' : '' }}>
                                    Truck (၆ ဘီး)
                                </option>

                                <option value="Truck (10 Wheels)"
                                    {{ old('vehicle_type', $driver->vehicle_type) == 'Truck (10 Wheels)' ? 'selected' : '' }}>
                                    Truck (၁၀ ဘီး)
                                </option>

                                <option value="Truck (12 Wheels)"
                                    {{ old('vehicle_type', $driver->vehicle_type) == 'Truck (12 Wheels)' ? 'selected' : '' }}>
                                    Truck (၁၂ ဘီး)
                                </option>

                                <option value="Tractor"
                                    {{ old('vehicle_type', $driver->vehicle_type) == 'Tractor' ? 'selected' : '' }}>
                                    Tractor
                                </option>

                            </select>

                            @error('vehicle_type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Vehicle Number --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                ယာဉ်နံပါတ်
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="vehicle_number"
                                value="{{ old('vehicle_number', $driver->vehicle_number) }}"
                                class="form-control @error('vehicle_number') is-invalid @enderror"
                                placeholder="ယာဉ်နံပါတ်">

                            @error('vehicle_number')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Brand --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                ယာဉ်အမှတ်တံဆိပ်
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="vehicle_brand"
                                value="{{ old('vehicle_brand', $driver->vehicle_brand) }}"
                                class="form-control @error('vehicle_brand') is-invalid @enderror"
                                placeholder="ဥပမာ - Toyota">

                            @error('vehicle_brand')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Model --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                ယာဉ်မော်ဒယ်
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text" name="vehicle_model"
                                value="{{ old('vehicle_model', $driver->vehicle_model) }}"
                                class="form-control @error('vehicle_model') is-invalid @enderror"
                                placeholder="ယာဉ်မော်ဒယ်">

                            @error('vehicle_model')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Capacity --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                အများဆုံး သယ်ဆောင်နိုင်သော ဝန်ပမာဏ (တန်)
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <input type="number" name="load_capacity"
                                    value="{{ old('load_capacity', $driver->load_capacity) }}" min="0.1"
                                    step="0.01" class="form-control @error('load_capacity') is-invalid @enderror"
                                    placeholder="ဥပမာ - 5">

                                <span class="input-group-text">
                                    တန်
                                </span>

                            </div>

                            @error('load_capacity')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Fuel Type --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                လောင်စာဆီအမျိုးအစား
                                <span class="text-danger">*</span>
                            </label>

                            <select name="fuel_type" class="form-select @error('fuel_type') is-invalid @enderror">

                                <option value="">
                                    လောင်စာဆီအမျိုးအစား
                                </option>

                                <option value="Diesel"
                                    {{ old('fuel_type', $driver->fuel_type) == 'Diesel' ? 'selected' : '' }}>
                                    Diesel
                                </option>

                                <option value="Petrol"
                                    {{ old('fuel_type', $driver->fuel_type) == 'Petrol' ? 'selected' : '' }}>
                                    Petrol
                                </option>

                            </select>

                            @error('fuel_type')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>


                        {{-- Fuel Consumption --}}
                        <div class="col-md-6">

                            <label class="form-label fw-semibold">
                                လောင်စာဆီသုံးစွဲမှု
                                <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">

                                <input type="number" name="fuel_consumption"
                                    value="{{ old('fuel_consumption', $driver->fuel_consumption ?? '') }}" min="0.1"
                                    step="0.01" class="form-control @error('fuel_consumption') is-invalid @enderror"
                                    placeholder="ဥပမာ - 8">

                                <span class="input-group-text">
                                    km / L
                                </span>

                            </div>

                            @error('fuel_consumption')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>

            </div>



            {{-- ================= ACTION ================= --}}

            <div class="card border-0 shadow-sm rounded-4">

                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                        <div class="text-muted small">

                            <i class="fa-solid fa-shield-halved text-success me-1"></i>

                            သင့် Profile အချက်အလက်များကို လုံခြုံစွာ သိမ်းဆည်းပေးပါမည်။

                        </div>

                        <div class="d-flex gap-2">

                            <a href="{{ route('driver#profile') }}" class="btn btn-light border rounded-pill px-4">
                                ပယ်ဖျက်မည်
                            </a>

                            <button type="submit" class="btn btn-success rounded-pill px-5">

                                <i class="fa-solid fa-floppy-disk me-2"></i>

                                အချက်အလက်များ သိမ်းဆည်းမည်

                            </button>

                        </div>

                    </div>

                </div>

            </div>

        </form>

    </div>

@endsection
@section('js')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /*
            |--------------------------------------------------------------------------
            | Existing Driver Location
            |--------------------------------------------------------------------------
            */

            let existingLat = parseFloat(
                @json(old('latitude', $driver->latitude))
            );

            let existingLng = parseFloat(
                @json(old('longitude', $driver->longitude))
            );


            /*
            |--------------------------------------------------------------------------
            | Default Location
            |--------------------------------------------------------------------------
            |
            | If Driver has no saved location,
            | use Myanmar approximate center.
            |
            */

            if (isNaN(existingLat) || isNaN(existingLng)) {

                existingLat = 21.9162;
                existingLng = 95.9560;

            }


            /*
            |--------------------------------------------------------------------------
            | Initialize Map
            |--------------------------------------------------------------------------
            */

            const map = L.map('map').setView(
                [existingLat, existingLng],
                13
            );


            /*
            |--------------------------------------------------------------------------
            | OpenStreetMap
            |--------------------------------------------------------------------------
            */

            L.tileLayer(
                'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }
            ).addTo(map);


            /*
            |--------------------------------------------------------------------------
            | Marker
            |--------------------------------------------------------------------------
            */

            let marker = L.marker(
                [existingLat, existingLng], {
                    draggable: true
                }
            ).addTo(map);


            /*
            |--------------------------------------------------------------------------
            | Set Coordinates
            |--------------------------------------------------------------------------
            */

            function setCoordinates(lat, lng) {

                document.getElementById('latitude').value =
                    Number(lat).toFixed(7);

                document.getElementById('longitude').value =
                    Number(lng).toFixed(7);

            }


            /*
            |--------------------------------------------------------------------------
            | Initial Coordinates
            |--------------------------------------------------------------------------
            */

            setCoordinates(existingLat, existingLng);


            /*
            |--------------------------------------------------------------------------
            | Click Map
            |--------------------------------------------------------------------------
            */

            map.on('click', function(event) {

                const lat = event.latlng.lat;
                const lng = event.latlng.lng;

                marker.setLatLng([lat, lng]);

                setCoordinates(lat, lng);

            });


            /*
            |--------------------------------------------------------------------------
            | Drag Marker
            |--------------------------------------------------------------------------
            */

            marker.on('dragend', function(event) {

                const position = event.target.getLatLng();

                setCoordinates(
                    position.lat,
                    position.lng
                );

            });

        });


        /*
        |--------------------------------------------------------------------------
        | Vehicle Image Preview
        |--------------------------------------------------------------------------
        */

        function previewVehicle(event) {

            const image = document.getElementById('vehiclePreview');

            const file = event.target.files[0];

            if (!file) {

                image.style.display = 'none';

                return;
            }

            image.src = URL.createObjectURL(file);

            image.style.display = 'block';

        }

        function previewDriverPhoto(event) {

            const file = event.target.files[0];

            if (!file) {
                return;
            }

            const preview = document.getElementById('driverPhotoPreview');
            const placeholder = document.getElementById('driverPhotoPlaceholder');

            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';

            if (placeholder) {
                placeholder.style.display = 'none';
            }
        }
    </script>
@endsection
