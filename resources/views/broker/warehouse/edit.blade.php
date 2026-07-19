@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ဂိုဒေါင်ပြင်ဆင်ခြင်း
            </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb align-items-center mb-0 lh-1">
                    <li class="breadcrumb-item">
                        <a class="d-flex align-items-center text-decoration-none"
                            href="{{ route('broker#brokerDashboard') }}">
                            <i class="ri-home-8-line fs-15 text-primary me-1">
                            </i>
                            <span class="text-body fs-14 hover">
                                ပင်မစာမျက်နှာ
                            </span>
                        </a>
                    </li>
                    <li aria-current="page" class="breadcrumb-item active">
                        <a href="{{ route('warehouse#directPage') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                ဂိုဒေါင်စာရင်း
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            ဂိုဒေါင်ပြင်ဆင်ခြင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <div class="row mt-3">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('warehouse#update' , $warehouse->id) }}" method="post">
                            @csrf

                            {{-- <input type="hidden" name="purchase_id" value="{{ $purchase->id }}"> --}}
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    ဂိုဒေါင်အမည်
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('name')
                                    is-invalid
                                @enderror"
                                        name="name" value="{{ old('name' , $warehouse->name) }}" id="floatingInput1"
                                        placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        ဂိုဒေါင်အမည်ထည့်ရန်
                                    </label>
                                    @error('name')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    ဂိုဒေါင်သိုလှောင်နိုင်စွမ်း (MT)
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('capacity')
                                    is-invalid
                                @enderror"
                                        name="capacity" value="{{ old('capacity' , $warehouse->capacity) }}" id="floatingInput1"
                                        placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        သိုလှောင်နိုင်စွမ်းထည့်ရန်
                                    </label>
                                    @error('capacity')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    ဂိုဒေါင်တည်ရှိသည့်မြို့
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('city')
                                    is-invalid
                                @enderror"
                                        name="city" value="{{ old('city' , $warehouse->city) }}" id="floatingInput1"
                                        placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        ဂိုဒေါင်တည်ရှိသည့်မြို့ထည့်ရန်
                                    </label>
                                    @error('city')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    ဂိုဒေါင်တည်နေရာ
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('location')
                                    is-invalid
                                @enderror"
                                        name="location" value="{{ old('location' , $warehouse->location) }}" id="floatingInput1"
                                        placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        ဂိုဒေါင်တည်နေရာထည့်ရန်
                                    </label>
                                    @error('location')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-center">
                                <button id="submitBtn" class="btn btn-primary fw-normal text-white" type="submit">
                                    ဂိုဒေါင်ပြင်ဆင်မည်
                                </button>
                            </div>
                        </form>
                </div>
            </div>
        </div>
    </div>
@endsection
