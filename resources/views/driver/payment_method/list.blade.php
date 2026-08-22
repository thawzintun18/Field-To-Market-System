@extends('driver.layouts.main')

@section('content')
    <div class="container-fluid py-4">

        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h4 class="fw-bold mb-1">

                    <i class="fa-solid fa-wallet text-primary me-2"></i>

                    ငွေလက်ခံမည့် Payment Methods

                </h4>

                <p class="text-muted mb-0">
                    ပို့ဆောင်ခ လက်ခံရန် အသုံးပြုမည့် Payment Account များ
                </p>

            </div>


            <a href="{{ route('driver#paymentMethodCreate') }}" class="btn btn-primary">

                <i class="fa-solid fa-plus me-1"></i>

                Payment Method ထည့်ရန်

            </a>

        </div>


        {{-- Success Message --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">

                <i class="fa-solid fa-circle-check me-1"></i>

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert">
                </button>

            </div>
        @endif


        {{-- Payment Methods --}}
        <div class="row g-4">

            @forelse ($paymentMethods as $item)
                <div class="col-md-6 col-xl-4">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body p-4">

                            {{-- Header --}}
                            <div
                                class="d-flex justify-content-between
                                    align-items-start mb-4">

                                <div>

                                    <div class="bg-primary bg-opacity-10
                                            rounded-circle
                                            d-flex align-items-center
                                            justify-content-center"
                                        style="width: 50px; height: 50px;">

                                        <i
                                            class="fa-solid fa-wallet
                                              text-primary fs-5"></i>

                                    </div>

                                </div>


                                {{-- Status --}}
                                @if ($item->status == 'approved')
                                    <span class="badge bg-success">
                                        <i class="fa-solid fa-check me-1"></i>
                                        Approved
                                    </span>
                                @elseif ($item->status == 'pending')
                                    <span class="badge bg-warning text-dark">
                                        <i class="fa-solid fa-clock me-1"></i>
                                        Pending
                                    </span>
                                @elseif ($item->status == 'rejected')
                                    <span class="badge bg-danger">
                                        <i class="fa-solid fa-xmark me-1"></i>
                                        Rejected
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif

                            </div>


                            {{-- Method --}}
                            <h5 class="fw-bold mb-3">
                                {{ $item->method_type }}
                            </h5>


                            {{-- Account Name --}}
                            <div class="mb-3">

                                <small class="text-muted d-block">
                                    Account Name
                                </small>

                                <span class="fw-semibold">
                                    {{ $item->account_name }}
                                </span>

                            </div>


                            {{-- Account Number --}}
                            <div class="mb-4">

                                <small class="text-muted d-block">
                                    Account Number
                                </small>

                                <span class="fw-semibold">

                                    {{ $item->account_number }}

                                </span>

                            </div>


                            <hr>


                            {{-- Actions --}}
                            <div class="d-flex gap-2">

                                <a href="{{ route('driver#paymentMethodEdit', $item->id) }}"
                                    class="btn btn-outline-primary
                                       btn-sm flex-grow-1">

                                    <i class="fa-solid fa-pen me-1"></i>

                                    ပြင်ရန်

                                </a>


                                <form
                                    action="{{ route('driver#paymentMethodDelete', $item->id) }}"
                                    method="POST"
                                    onsubmit="return confirm(
                                    'ဒီ Payment Method ကို ဖျက်မှာ သေချာပါသလား?'
                                );">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-outline-danger btn-sm">

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-12">

                    <div class="card border-0 shadow-sm">

                        <div class="card-body text-center py-5">

                            <i class="fa-solid fa-wallet
                                  fa-3x text-muted mb-3"></i>

                            <h5 class="fw-bold">
                                Payment Method မရှိသေးပါ
                            </h5>

                            <p class="text-muted">
                                ပို့ဆောင်ခ လက်ခံရန် Payment Method
                                တစ်ခုထည့်သွင်းပါ။
                            </p>

                            <a href="{{ route('driver#paymentMethodCreate') }}"
                                class="btn btn-primary">

                                <i class="fa-solid fa-plus me-1"></i>

                                Payment Method ထည့်ရန်

                            </a>

                        </div>

                    </div>

                </div>
            @endforelse

        </div>

    </div>
@endsection
