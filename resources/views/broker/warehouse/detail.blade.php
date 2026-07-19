@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ဂိုဒေါင်အသေးစိတ်အချက်အလက်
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
                            ဂိုဒေါင်အသေးစိတ်အချက်အလက်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            {{-- <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="ri-storehouse-line me-2"></i>
                    ဂိုဒေါင်အချက်အလက်
                </h5>
            </div> --}}

            <div class="card-body">
                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            ဂိုဒေါင်အမည်
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $warehouse[0]->name }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted">
                            မြို့
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $warehouse[0]->city }}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold text-muted">
                            ဂိုဒေါင်တည်နေရာ
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            {{ $warehouse[0]->location }}
                        </div>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label fw-semibold text-muted">
                            ဂိုဒေါင်သိုလှောင်နိုင်စွမ်း
                        </label>
                        <div class="border rounded-3 bg-light p-3">
                            <i class="ri-scales-3-line text-primary me-2"></i>
                            {{ $warehouse[0]->capacity }} MT
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
