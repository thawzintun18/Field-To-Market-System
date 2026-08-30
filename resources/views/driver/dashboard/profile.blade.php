@extends('driver.layouts.main')

@section('css')
    <style>
        /* Section Icon */
        .section-icon {
            width: 42px;
            height: 42px;

            border-radius: 10px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 17px;
        }


        /* Profile Info Icon */
        .info-icon {
            width: 38px;
            height: 38px;

            min-width: 38px;

            border-radius: 9px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 14px;
        }


        /* Detail Items */
        .detail-item {
            padding: 16px 20px 16px 0;

            border-bottom: 1px solid #f0f0f0;
        }


        .detail-item:nth-last-child(-n+2) {
            border-bottom: none;
        }


        /* Vehicle Image */
        .vehicle-image-wrapper {
            width: 100%;
            height: 210px;

            overflow: hidden;

            border-radius: 12px;

            background: #f8f9fa;
        }


        .vehicle-image-wrapper img {
            width: 100%;
            height: 100%;

            object-fit: cover;

            transition: transform 0.3s ease;
        }


        .vehicle-image-wrapper:hover img {
            transform: scale(1.04);
        }


        /* Vehicle Placeholder */
        .vehicle-placeholder {
            width: 100%;
            height: 100%;

            display: flex;
            flex-direction: column;

            align-items: center;
            justify-content: center;

            color: #adb5bd;
        }


        .vehicle-placeholder i {
            font-size: 48px;

            margin-bottom: 10px;
        }


        .vehicle-placeholder span {
            font-size: 13px;
        }


        /* Card Hover */
        .card {
            transition: all 0.2s ease;
        }


        .card:hover {
            transform: translateY(-2px);
        }


        /* Mobile */
        @media (max-width: 767.98px) {

            .detail-item {
                padding-right: 0;

                border-bottom: 1px solid #f0f0f0 !important;
            }

            .detail-item:last-child {
                border-bottom: none !important;
            }

            .vehicle-image-wrapper {
                height: 200px;
            }

        }

        /* =========================================================
           EDIT PROFILE BUTTON
        ========================================================= */

        .edit-profile-btn {
            min-height: 50px;

            display: inline-flex;
            align-items: center;

            gap: 10px;

            padding: 7px 13px 7px 8px;

            border-radius: 12px;

            text-decoration: none;

            color: #ffffff;

            background: linear-gradient(135deg,
                    #344e63,
                    #3d8f8a);

            box-shadow:
                0 6px 16px rgba(52, 78, 99, 0.15);

            font-size: 15px;
            font-weight: 700;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                background 0.25s ease;
        }

        .edit-profile-btn:hover {
            color: #ffffff;

            transform: translateY(-2px);

            background: linear-gradient(135deg,
                    #2d4659,
                    #347f7b);

            box-shadow:
                0 10px 22px rgba(52, 78, 99, 0.22);
        }


        /* Icon Box */

        .edit-profile-icon {
            width: 36px;
            height: 36px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 9px;

            color: #ffffff;

            background: rgba(255, 255, 255, 0.14);

            font-size: 15px;
        }


        /* Text */

        .edit-profile-text {
            line-height: 1.4;
        }


        /* Arrow */

        .edit-profile-arrow {
            margin-left: 4px;

            font-size: 13px;

            transition: transform 0.25s ease;
        }

        .edit-profile-btn:hover .edit-profile-arrow {
            transform: translateX(4px);
        }


        /* Mobile */

        @media (max-width: 576px) {

            .edit-profile-btn {
                width: 100%;

                justify-content: flex-start;

                font-size: 14px;
            }
        }
    </style>
@endsection
@section('content')
    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <div class="d-flex align-items-center mb-1">
                    <div class="bg-primary bg-opacity-10 rounded-3 p-2 me-2">
                        <i class="fa-solid fa-id-card text-primary fs-5"></i>
                    </div>

                    <h4 class="fw-bold mb-0">
                        Driver Profile
                    </h4>
                </div>

                <p class="text-muted mb-0">
                    သင်၏ ကိုယ်ရေးအချက်အလက်နှင့် ယာဉ်အချက်အလက်များ
                </p>
            </div>

        </div>


        <div class="row g-4">
            <div class="col-lg-4">

                <div class="card border-0 shadow-sm h-100 overflow-hidden">

                    {{-- Top Accent --}}
                    <div class="bg-primary" style="height: 6px;"></div>

                    <div class="card-body text-center p-4">

                        {{-- Profile Icon --}}
                        <div class="mb-3">

                            @if ($driver->profile && file_exists(public_path('DriverImages/' . $driver->profile)))
                                <img src="{{ asset('DriverImages/' . $driver->profile) }}" alt="Profile"
                                    class="rounded-circle mx-auto d-block"
                                    style="width: 110px; height: 110px; object-fit: cover;">
                            @else
                                <div class="rounded-circle mx-auto
                                            d-flex align-items-center
                                            justify-content-center
                                            bg-primary bg-opacity-10"
                                    style="width: 110px; height: 110px;">

                                    <i class="fa-solid fa-user-tie text-primary" style="font-size: 48px;"></i>

                                </div>
                            @endif

                        </div>


                        {{-- Name --}}
                        <h5 class="fw-bold mb-1">
                            {{ $driver->name }}
                        </h5>

                        <p class="text-muted mb-3">
                            <i class="fa-solid fa-truck-fast me-1"></i>
                            Driver
                        </p>


                        {{-- Status --}}
                        @if ($driver->driver_status == 'approved')
                            <span
                                class="badge bg-success bg-opacity-10 text-success
                                     border border-success-subtle px-3 py-2">
                                <i class="fa-solid fa-circle-check me-1"></i>
                                Approved
                            </span>
                        @elseif ($driver->driver_status == 'pending')
                            <span
                                class="badge bg-warning bg-opacity-10 text-warning
                                     border border-warning-subtle px-3 py-2">
                                <i class="fa-solid fa-clock me-1"></i>
                                Pending
                            </span>
                        @elseif ($driver->driver_status == 'rejected')
                            <span
                                class="badge bg-danger bg-opacity-10 text-danger
                                     border border-danger-subtle px-3 py-2">
                                <i class="fa-solid fa-circle-xmark me-1"></i>
                                Rejected
                            </span>
                        @else
                            <span
                                class="badge bg-secondary bg-opacity-10 text-secondary
                                     border px-3 py-2">
                                {{ ucfirst($driver->driver_status ?? 'Unknown') }}
                            </span>
                        @endif


                        <hr class="my-4">


                        {{-- Contact Information --}}
                        <div class="text-start">

                            {{-- Phone --}}
                            <div class="profile-info-item d-flex align-items-start mb-3">

                                <div class="info-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="fa-solid fa-phone"></i>
                                </div>

                                <div class="ms-3">

                                    <small class="text-muted d-block mb-1">
                                        Phone
                                    </small>

                                    <span class="fw-semibold">
                                        {{ $driver->phone ?? '-' }}
                                    </span>

                                </div>

                            </div>


                            {{-- Email --}}
                            <div class="profile-info-item d-flex align-items-start mb-3">

                                <div class="info-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="fa-solid fa-envelope"></i>
                                </div>

                                <div class="ms-3">

                                    <small class="text-muted d-block mb-1">
                                        Email
                                    </small>

                                    <span class="fw-semibold text-break">
                                        {{ $driver->email ?? '-' }}
                                    </span>

                                </div>

                            </div>

                            {{-- Location --}}
                            <div class="profile-info-item d-flex align-items-start">

                                <div class="info-icon bg-primary bg-opacity-10 text-primary">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>

                                <div class="ms-3">

                                    <small class="text-muted d-block mb-1">
                                        Location
                                    </small>

                                    <span class="fw-semibold">
                                        {{ $driver->township ?? '-' }}/
                                        {{ $driver->state_region ?? '-' }}
                                    </span>

                                </div>

                            </div>

                            <div class="profile-info-item d-flex align-items-start m-3">
                                <a href="{{ route('driver#editProfile') }}" class="edit-profile-btn">

                                    <span class="edit-profile-icon">
                                        <i class="fa-solid fa-user-pen"></i>
                                    </span>

                                    <span class="edit-profile-text">
                                        ကိုယ်ရေးအချက်အလက်ပြင်ဆင်ရန်
                                    </span>

                                    <i class="fa-solid fa-arrow-right edit-profile-arrow"></i>

                                </a>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-8">


                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white border-0 p-4 pb-2">

                        <div class="d-flex align-items-center">

                            <div class="section-icon bg-primary bg-opacity-10 text-primary me-3">
                                <i class="fa-solid fa-user"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-0">
                                    ကိုယ်ရေးအချက်အလက်
                                </h5>

                                <small class="text-muted">
                                    Personal Information
                                </small>
                            </div>

                        </div>

                    </div>


                    <div class="card-body p-4 pt-3">

                        <div class="row g-0">

                            {{-- Name --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    အမည်
                                </small>

                                <span class="fw-semibold">
                                    {{ $driver->name ?? '-' }}
                                </span>

                            </div>


                            {{-- Gender --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    ကျား / မ
                                </small>

                                <span class="fw-semibold">
                                    {{ $driver->gender == 'Male' ? 'ကျား' : ($driver->gender == 'Female' ? 'မ' : '-') }}
                                </span>

                            </div>


                            {{-- Phone --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    ဖုန်းနံပါတ်
                                </small>

                                <span class="fw-semibold">
                                    {{ $driver->phone ?? '-' }}
                                </span>

                            </div>


                            {{-- DOB --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    မွေးသက္ကရာဇ်
                                </small>

                                <span class="fw-semibold">

                                    {{ $driver->date_of_birth ? \Carbon\Carbon::parse($driver->date_of_birth)->format('d M Y') : '-' }}

                                </span>

                            </div>


                            {{-- NRC --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    NRC
                                </small>

                                <span class="fw-semibold">
                                    {{ $driver->nrc ?? '-' }}
                                </span>

                            </div>


                            {{-- Township --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    မြို့နယ်
                                </small>

                                <span class="fw-semibold">
                                    {{ $driver->township ?? '-' }}
                                </span>

                            </div>


                            {{-- Region --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    တိုင်းဒေသကြီး / ပြည်နယ်
                                </small>

                                <span class="fw-semibold">
                                    {{ $driver->state_region ?? '-' }}
                                </span>

                            </div>


                            {{-- Address --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    လိပ်စာ
                                </small>

                                <span class="fw-semibold">
                                    {{ $driver->address ?? '-' }}
                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white border-0 p-4 pb-2">

                        <div class="d-flex align-items-center">

                            <div class="section-icon bg-warning bg-opacity-10 text-warning me-3">
                                <i class="fa-solid fa-id-badge"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-0">
                                    ယာဉ်မောင်းလိုင်စင်အချက်အလက်
                                </h5>

                                <small class="text-muted">
                                    Driving License Information
                                </small>
                            </div>

                        </div>

                    </div>


                    <div class="card-body p-4 pt-3">

                        <div class="row g-0">

                            {{-- License Number --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    License Number
                                </small>

                                <span class="fw-semibold">
                                    {{ $driver->license_number ?? '-' }}
                                </span>

                            </div>


                            {{-- Expiry --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    License Expiry
                                </small>

                                <span class="fw-semibold">

                                    {{ $driver->license_expiry ? \Carbon\Carbon::parse($driver->license_expiry)->format('d M Y') : '-' }}

                                </span>

                            </div>


                            {{-- Experience --}}
                            <div class="col-md-6 detail-item">

                                <small class="text-muted d-block mb-1">
                                    မောင်းနှင်သည့်အတွေ့အကြုံ
                                </small>

                                <span class="fw-semibold">

                                    {{ $driver->experience_year ?? 0 }}
                                    နှစ်

                                </span>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white border-0 p-4 pb-2">

                        <div class="d-flex align-items-center">

                            <div class="section-icon bg-success bg-opacity-10 text-success me-3">
                                <i class="fa-solid fa-truck"></i>
                            </div>

                            <div>
                                <h5 class="fw-bold mb-0">
                                    ယာဉ်အချက်အလက်
                                </h5>

                                <small class="text-muted">
                                    Vehicle Information
                                </small>
                            </div>

                        </div>

                    </div>


                    <div class="card-body p-4 pt-3">

                        <div class="row g-4">


                            {{-- Vehicle Image --}}
                            <div class="col-md-4">

                                <div class="vehicle-image-wrapper">

                                    @if ($driver->vehicle_image)
                                        <img src="{{ asset('DriverVehicle/' . $driver->vehicle_image) }}"
                                            class="img-fluid rounded-3" alt="Vehicle Image">
                                    @else
                                        <div class="vehicle-placeholder">

                                            <i class="fa-solid fa-truck"></i>

                                            <span>
                                                No Vehicle Image
                                            </span>

                                        </div>
                                    @endif

                                </div>

                            </div>



                            {{-- Vehicle Details --}}
                            <div class="col-md-8">

                                <div class="row g-0">

                                    {{-- Type --}}
                                    <div class="col-md-6 detail-item">

                                        <small class="text-muted d-block mb-1">
                                            ယာဉ်အမျိုးအစား
                                        </small>

                                        <span class="fw-semibold">
                                            {{ $driver->vehicle_type ?? '-' }}
                                        </span>

                                    </div>


                                    {{-- Number --}}
                                    <div class="col-md-6 detail-item">

                                        <small class="text-muted d-block mb-1">
                                            ယာဉ်အမှတ်
                                        </small>

                                        <span class="fw-semibold">
                                            {{ $driver->vehicle_number ?? '-' }}
                                        </span>

                                    </div>


                                    {{-- Brand --}}
                                    <div class="col-md-6 detail-item">

                                        <small class="text-muted d-block mb-1">
                                            Brand
                                        </small>

                                        <span class="fw-semibold">
                                            {{ $driver->vehicle_brand ?? '-' }}
                                        </span>

                                    </div>


                                    {{-- Model --}}
                                    <div class="col-md-6 detail-item">

                                        <small class="text-muted d-block mb-1">
                                            Model
                                        </small>

                                        <span class="fw-semibold">
                                            {{ $driver->vehicle_model ?? '-' }}
                                        </span>

                                    </div>


                                    {{-- Capacity --}}
                                    <div class="col-md-6 detail-item">

                                        <small class="text-muted d-block mb-1">
                                            Load Capacity
                                        </small>

                                        <span class="fw-semibold">

                                            {{ number_format($driver->load_capacity ?? 0, 2) }}
                                            kg

                                        </span>

                                    </div>


                                    {{-- Fuel Type --}}
                                    <div class="col-md-6 detail-item">

                                        <small class="text-muted d-block mb-1">
                                            Fuel Type
                                        </small>

                                        <span class="fw-semibold">
                                            {{ $driver->fuel_type ?? '-' }}
                                        </span>

                                    </div>


                                    {{-- Fuel Consumption --}}
                                    <div class="col-md-6 detail-item">

                                        <small class="text-muted d-block mb-1">
                                            Fuel Consumption
                                        </small>

                                        <span class="fw-semibold">

                                            @if ($driver->fuel_consumption)
                                                {{ number_format($driver->fuel_consumption, 2) }}
                                                km/L
                                            @else
                                                -
                                            @endif

                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection
