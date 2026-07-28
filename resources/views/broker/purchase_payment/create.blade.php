@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ငွေပေးချေမှုလုပ်ဆောင်ရန်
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
                        <a href="{{ route('purchase#list') }}" class="text-decoration-none">
                            <span class="text-body fs-14 hover">
                                ဝယ်ယူမှုမှတ်တမ်းများ
                            </span>
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            ငွေပေးချေမှု
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <div class="row mt-3">
                <div class="col-md-6 offset-md-3">
                    <form action="{{ route('purchasePayment#create') }}" method="post">
                        @csrf

                        <input type="hidden" name="purchaseId" value="{{ $purchase->id }}">

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                ပမာဏ
                            </label>
                            <div class="form-floating">
                                <input id="totalAmount" readonly
                                    class="form-control @error('totalAmount')
                                    is-invalid
                                @enderror"
                                    name="totalAmount" value="{{ old('totalAmount', ($purchase->total_amount) - $paidAmount ) }}"
                                    id="floatingInput1" type="text" />
                                <label for="floatingInput1">
                                    ပမာဏထည့်ရန်
                                </label>
                                @error('totalAmount')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20">
                            <label class="label fs-16 mb-2">
                                ပေးချေမည့်ပမာဏ
                            </label>
                            <div class="form-floating">
                                <input id="paidAmount"
                                    class="form-control @error('paidAmount')
                                    is-invalid
                                @enderror"
                                    name="paidAmount" value="{{ old('paidAmount') }}" id="floatingInput1"
                                    placeholder="Event name" type="text" />
                                <label for="floatingInput1">
                                    ပေးချေမည့်ပမာဏထည့်ရန်
                                </label>
                                @error('paidAmount')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-20" id="gradeSection">
                                <label class="label fs-16 mb-2">
                                ငွေပေးချေမှုစနစ်ရွေးချယ်ပါ
                            </label>
                            <div class="form-floating">
                                <select name="farmerPaymentMethod" id="farmerPaymentMethod"
                                    class="form-select @error('farmerPaymentMethod') is-invalid @enderror">

                                    <option value="" class=" text-bold">ငွေပေးချေမှုစနစ်ရွေးချယ်ပါ</option>

                                    @foreach ($farmerPaymentMethod as $item)
                                        <option value="{{ $item->id }}" data-status="{{ $item->status }}"
                                            data-account="{{ $item->account_number }}"
                                            {{ old('farmerPaymentMethod') == $item->id ? 'selected' : '' }}>

                                            {{ $item->method_type }} ({{ $item->account_name }}) ({{ $item->status }})
                                        </option>
                                    @endforeach

                                </select>
                                @error('farmerPaymentMethod')
                                    <div class="invalid-feedback"> {{ $message }} </div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3 d-none" id="accountSection">
                            {{-- <label class="form-label">အကောင့်နံပါတ်</label> --}}
                            <label for="floatingInput1">အကောင့်နံပါတ်အားကူးယူရန်</label>
                            <input type="text" id="accountNumber" placeholder="အကောင့်နံပါတ်အားကူးယူရန်"
                                class="form-control" readonly>
                        </div>

                        <div class="d-flex justify-content-center">
                            <button id="submitBtn" class="btn btn-primary fw-normal text-white" type="submit">
                                ပေးချေမည်
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        document.getElementById('farmerPaymentMethod').addEventListener('change', function() {

            let selected = this.options[this.selectedIndex];
            let status = selected.dataset.status;
            let account = selected.dataset.account;

            let accountSection = document.getElementById('accountSection');
            let accountNumber = document.getElementById('accountNumber');

            if (status === 'Confirm') {
                accountSection.classList.remove('d-none');
                accountNumber.value = account;
            } else {
                accountSection.classList.add('d-none');
                accountNumber.value = '';
            }
        });
    </script>
@endsection
