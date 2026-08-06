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

                                        <div class="col-md-6 mb-3">
                                            <label>Full Name</label>
                                            <input type="text" name="name" class="form-control"
                                                placeholder="Enter Full Name">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Phone Number</label>
                                            <input type="text" name="phone" class="form-control"
                                                placeholder="09xxxxxxxxx">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Email</label>
                                            <input type="email" name="email" class="form-control"
                                                placeholder="example@gmail.com">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Date of Birth</label>
                                            <input type="date" name="dob" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Gender</label>
                                            <select name="gender" class="form-select">
                                                <option value="">Choose Gender</option>
                                                <option>Male</option>
                                                <option>Female</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>NRC Number</label>
                                            <input type="text" name="nrc" class="form-control">
                                        </div>

                                        <div class="col-md-12 mb-3">
                                            <label>Address</label>
                                            <textarea name="address" rows="3" class="form-control"></textarea>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Township</label>
                                            <input type="text" name="township" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>State / Region</label>
                                            <input type="text" name="state" class="form-control">
                                        </div>

                                    </div>

                                    <hr>

                                    <!-- Driver Information -->
                                    <h5 class="text-success mb-3">Driver Information</h5>

                                    <div class="row">

                                        <div class="col-md-6 mb-3">
                                            <label>Driving License Number</label>
                                            <input type="text" name="license_number" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>License Expiry Date</label>
                                            <input type="date" name="license_expiry" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Driving Experience (Years)</label>
                                            <input type="number" name="experience" class="form-control">
                                        </div>

                                    </div>

                                    <hr>

                                    <!-- Vehicle Information -->
                                    <h5 class="text-success mb-3">Vehicle Information</h5>

                                    <div class="row">

                                        <div class="col-md-6 mb-3">
                                            <label>Vehicle Type</label>
                                            <select name="vehicle_type" class="form-select">
                                                <option value="">Choose Vehicle</option>
                                                <option>Pickup</option>
                                                <option>Truck (6 Wheels)</option>
                                                <option>Truck (10 Wheels)</option>
                                                <option>Truck (12 Wheels)</option>
                                                <option>Tractor</option>
                                            </select>
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Vehicle Number Plate</label>
                                            <input type="text" name="vehicle_number" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Vehicle Brand</label>
                                            <input type="text" name="vehicle_brand" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Vehicle Model</label>
                                            <input type="text" name="vehicle_model" class="form-control">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label>Maximum Load Capacity (kg)</label>
                                            <input type="number" name="capacity" class="form-control">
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
