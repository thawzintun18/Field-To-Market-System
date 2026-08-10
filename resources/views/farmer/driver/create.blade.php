@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">ယာဉ်မောင်းသူအဖြစ် မှတ်ပုံတင်နိုင်ပါသည်</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#dashboard') }}">ပင်မစာမျက်နှာ</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('driver#directPage') }}">ယာဉ်မောင်းသူ မှတ်ပုံတင်ခြင်း</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer#dashboard') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col-md-6 offset-md-3">
                <div class="card ">
                    <div class="card-body">
                        <form action="{{ route('driver#create') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="card shadow">
                                <div class="card-header bg-success text-white">
                                    <h4 class="mb-0">Driver Registration</h4>
                                </div>

                                <div class="card-body">

                                    <!-- Personal Information -->
                                    <h5 class="text-success mb-3">Personal Information</h5>

                                    <div class="row">

                                        {{-- Full Name --}}
                                        {{-- <div class="col-md-6 mb-3">
                                            <label class="form-label">Full Name</label>

                                            <input type="text" name="name" value="{{ old('name') }}"
                                                class="form-control @error('name') is-invalid @enderror"
                                                placeholder="Enter Full Name">

                                            @error('name')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div> --}}


                                        {{-- Phone Number --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Phone Number</label>

                                            <input type="text" name="phone" value="{{ old('phone') }}"
                                                class="form-control @error('phone') is-invalid @enderror"
                                                placeholder="09xxxxxxxxx">

                                            @error('phone')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- Email --}}
                                        {{-- <div class="col-md-6 mb-3">
                                            <label class="form-label">Email</label>

                                            <input type="email" name="email" value="{{ old('email') }}"
                                                class="form-control @error('email') is-invalid @enderror"
                                                placeholder="example@gmail.com">

                                            @error('email')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div> --}}


                                        {{-- Date of Birth --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Date of Birth</label>

                                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}"
                                                class="form-control @error('date_of_birth') is-invalid @enderror">

                                            @error('date_of_birth')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- Gender --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Gender</label>

                                            <select name="gender"
                                                class="form-select @error('gender') is-invalid @enderror">

                                                <option value="">Choose Gender</option>

                                                <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>
                                                    Male
                                                </option>

                                                <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>
                                                    Female
                                                </option>

                                            </select>

                                            @error('gender')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- NRC --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">NRC Number</label>

                                            <input type="text" name="nrc" value="{{ old('nrc') }}"
                                                class="form-control @error('nrc') is-invalid @enderror"
                                                placeholder="Enter NRC Number">

                                            @error('nrc')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- Address --}}
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Address</label>

                                            <textarea name="address" rows="3" class="form-control @error('address') is-invalid @enderror"
                                                placeholder="Enter Address">{{ old('address') }}</textarea>

                                            @error('address')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- Township --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Township</label>

                                            <input type="text" name="township" value="{{ old('township') }}"
                                                class="form-control @error('township') is-invalid @enderror"
                                                placeholder="Enter Township">

                                            @error('township')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- State / Region --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">State / Region</label>

                                            <input type="text" name="state_region" value="{{ old('state_region') }}"
                                                class="form-control @error('state_region') is-invalid @enderror"
                                                placeholder="Enter State / Region">

                                            @error('state_region')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                    </div>

                                    <hr>

                                    <!-- Driver Information -->
                                    <h5 class="text-success mb-3">Driver Information</h5>

                                    <div class="row">

                                        {{-- Driving License Number --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Driving License Number</label>

                                            <input type="text" name="license_number"
                                                value="{{ old('license_number') }}"
                                                class="form-control @error('license_number') is-invalid @enderror"
                                                placeholder="Enter Driving License Number">

                                            @error('license_number')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- License Expiry Date --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">License Expiry Date</label>

                                            <input type="date" name="license_expiry"
                                                value="{{ old('license_expiry') }}"
                                                class="form-control @error('license_expiry') is-invalid @enderror">

                                            @error('license_expiry')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- Driving Experience --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Driving Experience (Years)</label>

                                            <input type="number" name="experience" value="{{ old('experience') }}"
                                                class="form-control @error('experience') is-invalid @enderror"
                                                placeholder="Enter Experience Years" min="0">

                                            @error('experience')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                    </div>

                                    <hr>

                                    <div class="d-flex justify-content-center my-3">
                                        <img src="" id="output" class=" rounded" style="display: none;"
                                            width="230px" height="200px" alt="">
                                    </div>

                                    <!-- Vehicle Information -->
                                    <h5 class="text-success mb-3">Vehicle Information</h5>

                                    <div class="row">

                                        {{-- Vehicle Photo --}}
                                        <div class="col-md-12 mb-3">
                                            <label class="form-label">Vehicle Photo</label>

                                            <input type="file" name="vehicle_image" accept="image/*"
                                                class="form-control @error('vehicle_image') is-invalid @enderror"
                                                onchange="loadFile(event)">

                                            @error('vehicle_image')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- Vehicle Type --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Vehicle Type</label>

                                            <select name="vehicle_type"
                                                class="form-select @error('vehicle_type') is-invalid @enderror">

                                                <option value="">Choose Vehicle</option>

                                                <option value="Pickup"
                                                    {{ old('vehicle_type') == 'Pickup' ? 'selected' : '' }}>
                                                    Pickup
                                                </option>

                                                <option value="Truck (6 Wheels)"
                                                    {{ old('vehicle_type') == 'Truck (6 Wheels)' ? 'selected' : '' }}>
                                                    Truck (6 Wheels)
                                                </option>

                                                <option value="Truck (10 Wheels)"
                                                    {{ old('vehicle_type') == 'Truck (10 Wheels)' ? 'selected' : '' }}>
                                                    Truck (10 Wheels)
                                                </option>

                                                <option value="Truck (12 Wheels)"
                                                    {{ old('vehicle_type') == 'Truck (12 Wheels)' ? 'selected' : '' }}>
                                                    Truck (12 Wheels)
                                                </option>

                                                <option value="Tractor"
                                                    {{ old('vehicle_type') == 'Tractor' ? 'selected' : '' }}>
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
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Vehicle Number Plate</label>

                                            <input type="text" name="vehicle_number"
                                                value="{{ old('vehicle_number') }}"
                                                class="form-control @error('vehicle_number') is-invalid @enderror"
                                                placeholder="Enter Vehicle Number">

                                            @error('vehicle_number')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- Vehicle Brand --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Vehicle Brand</label>

                                            <input type="text" name="vehicle_brand"
                                                value="{{ old('vehicle_brand') }}"
                                                class="form-control @error('vehicle_brand') is-invalid @enderror"
                                                placeholder="Enter Vehicle Brand">

                                            @error('vehicle_brand')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- Vehicle Model --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Vehicle Model</label>

                                            <input type="text" name="vehicle_model"
                                                value="{{ old('vehicle_model') }}"
                                                class="form-control @error('vehicle_model') is-invalid @enderror"
                                                placeholder="Enter Vehicle Model">

                                            @error('vehicle_model')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>


                                        {{-- Load Capacity --}}
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label">Maximum Load Capacity (kg)</label>

                                            <input type="number" name="capacity"
                                                value="{{ old('capacity') }}"
                                                class="form-control @error('capacity') is-invalid @enderror"
                                                placeholder="Enter Load Capacity" min="1" step="0.01">

                                            @error('capacity')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                    </div>

                                </div>

                                <div class="card-footer text-end">
                                    <button class="btn btn-success px-5">
                                        Register
                                    </button>
                                </div>

                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
