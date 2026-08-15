@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                ငွေလက်ခံအကောင့်စာရင်း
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

                    <li class="breadcrumb-item active" aria-current="page">
                        <span class="text-secondary">
                            ငွေလက်ခံအကောင့်စာရင်း
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="card bg-white p-20 rounded-10 border border-white mb-4">
            <div class="row mt-3">
                <div class="row">
                    <div class="col-md-4">
                        <form action="{{ route('brokerPaymentMethod#create') }}" method="post">
                            @csrf

                            {{-- <input type="hidden" name="purchase_id" value="{{ $purchase->id }}"> --}}
                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    ငွေလက်ခံနည်းလမ်း
                                </label>
                                <div class="form-floating">
                                    <select name="method_type" id="method_type"
                                        class="form-select form-control @error('method_type')
                                    is-invalid
                                @enderror"
                                        id="floatingSelect7" aria-label="Floating label select example">
                                        <option value="">ငွေလက်ခံနည်းလမ်း ရွေးချယ်ပါ</option>
                                        <option value="KBZPay" {{ old('method_type') == 'KBZPay' ? 'selected' : '' }}>KBZ
                                            Pay
                                        </option>
                                        <option value="WavePay" {{ old('method_type') == 'WavePay' ? 'selected' : '' }}>Wave
                                            Pay
                                        </option>
                                        <option value="AYAPay" {{ old('method_type') == 'AYAPay' ? 'selected' : '' }}>AYA
                                            Pay
                                        </option>
                                        <option value="YomaBank" {{ old('method_type') == 'YomaBank' ? 'selected' : '' }}>
                                            Yoma Bank
                                        </option>
                                        <option value="CBBank" {{ old('method_type') == 'CBBank' ? 'selected' : '' }}>CB
                                            Bank
                                        </option>
                                    </select>
                                    <label for="floatingSelect7">
                                        ဂိုဒေါင်အမည်ထည့်ရန်
                                    </label>
                                    @error('method_type')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    အကောင့်အမည်
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('account_name')
                                    is-invalid
                                @enderror"
                                        name="account_name" value="{{ old('account_name') }}" id="floatingInput1"
                                        placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        အကောင့်အမည်ထည့်ရန်
                                    </label>
                                    @error('account_name')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-20">
                                <label class="label fs-16 mb-2">
                                    အကောင့်နံပါတ်
                                </label>
                                <div class="form-floating">
                                    <input
                                        class="form-control @error('account_number')
                                    is-invalid
                                @enderror"
                                        name="account_number" value="{{ old('account_number') }}" id="floatingInput1"
                                        placeholder="Event name" type="text" />
                                    <label for="floatingInput1">
                                        အကောင့်နံပါတ်ထည့်ရန်
                                    </label>
                                    @error('account_number')
                                        <div class="invalid-feedback"> {{ $message }} </div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-flex justify-content-center">
                                <button id="submitBtn" class="btn btn-primary fw-normal text-white" type="submit">
                                    ငွေလက်ခံအကောင့် ထည့်သွင်းမည်
                                </button>
                            </div>
                        </form>
                    </div>
                    <div class="col-md-8">
                        <div class="card bg-white rounded-10 border border-white mb-4 mt-3 mt-md-0">
                            <div class="default-table-area mx-minus-1 table-team-members">
                                <div class="table-responsive">
                                    <table class="table align-middle w-100">
                                        <thead>
                                            <tr>
                                                <th class="fw-medium" scope="col">
                                                    ငွေလက်ခံနည်းလမ်း
                                                </th>
                                                <th class="fw-medium" scope="col">
                                                    အကောင့်အမည်
                                                </th>
                                                <th class="fw-medium text-start" scope="col">
                                                    အကောင့်နံပါတ်
                                                </th>
                                                <th class="fw-medium text-start" scope="col">
                                                    အခြေအနေ
                                                </th>
                                                <th class="fw-medium text-start" scope="col">
                                                    လုပ်ဆောင်ချက်
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if ($brokerPayment->count() > 0)
                                                @foreach ($brokerPayment as $item)
                                                    <tr>
                                                        <td class="border-0">
                                                            {{ $item->method_type }}
                                                        </td>
                                                        <td class="border-0">
                                                            {{ $item->account_name }}
                                                        </td>
                                                        <td class="border-0">
                                                            {{ $item->account_number }}
                                                        </td>
                                                        <td class="border-0">
                                                            @if ($item->status == 'pending')
                                                                <p class=" text-warning">Admin ခွင့်ပြုချက်ကို <br> စောင့်ဆိုင်းနေသည်</p>
                                                            @elseif($item->status == 'active')
                                                                <p class=" text-success">အသုံးပြုနေသည်</p>
                                                            @elseif($item->status == 'inactive')
                                                                <p class=" text-primary">အသုံးမပြုပါ</p>
                                                            @elseif($item->status == 'rejected')
                                                                <p class=" text-danger">ငြင်းပယ်ထားသည်</p>
                                                            @endif
                                                        </td>
                                                        <td class="border-0">
                                                            <div class="d-flex justify-content-end" style="gap: 12px;">
                                                                <div class=" d-flex justify-content-center">
                                                                    <a href="{{ route('brokerPaymentMethod#edit', $item->id) }}"
                                                                        class="mx-1"><i
                                                                            class="fa-solid fa-pen-to-square text-primary fs-4"></i></a>
                                                                    <button class="mx-1 border-0 bg-transparent"
                                                                        onclick="DeleteData({{ $item->id }})"><i
                                                                            class="fa-solid fa-trash text-danger fs-4"></i></button>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="5" class=" text-center text-primary">
                                                        ငွေလက်ခံအကောင့်မရှိသေးပါ
                                                    </td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div
                            class="d-flex justify-content-center justify-content-sm-end align-items-center text-center flex-wrap gap-2 showing-wrap pt-15 p-20">
                            <span>{{ $brokerPayment->links() }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection


@section('DeleteData')
    <script>
        function DeleteData(id) {
            Swal.fire({
                title: "သေချာပါသလား?",
                text: "ဖျက်ပြီးပါက ပြန်လည်ရယူ၍ မရနိုင်ပါ။",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "ဖျက်မည်",
                cancelButtonText: "မဖျက်တော့ပါ"
            }).then((result) => {

                if (result.isConfirmed) {

                    Swal.fire({
                        title: "ဖျက်ပြီးပါပြီ!",
                        text: "ငွေလက်ခံအကောင့်ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/broker/brokerPaymentMethod/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection
