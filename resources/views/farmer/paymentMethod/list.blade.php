@extends('farmer.layout.main')

@section('content')
    <div class="container mt-4">
        {{-- <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer#dashboard') }}">ပင်မစာမျက်နှာ</a>
                </div>
            </div>
        </div> --}}
        <div class="card mt-3">
            <div class="row">
                <div class="d-flex justify-content-between my-3">
                    <div class=" d-flex justify-content-start ms-5">
                        <h3 class=" fw-bold">ငွေလက်ခံအကောင့်များ</h3>
                    </div>
                    <div class="d-flex justify-content-end me-3">
                        <a href="{{ route('farmer#paymentPage') }}" class=" add-btn"><i
                                class=" me-2 fa-solid fa-plus"></i>အကောင့်အသစ်ထည့်ရန်</a>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover shadow-sm text-center">
                        <thead class="table-dark">
                            <tr class="text-center py-3">
                                <th>ငွေလက်ခံနည်းလမ်း</th>
                                <th>အကောင့်အမည်</th>
                                <th>အကောင့်နံပါတ်</th>
                                <th>အခြေအနေ</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="table-light">

                            @if ($payments->isEmpty())
                                <tr>
                                    <td colspan="5">
                                        <p class="text-center text-primary">ငွေလက်ခံအကောင့်များ မရှိသေးပါ။</p>
                                    </td>
                                </tr>
                            @else
                                @foreach ($payments as $item)
                                    <tr>
                                        <td>{!! $item->method_type != null ? $item->method_type : '<i class="fa-solid fa-x text-danger text-center"></i>' !!}</td>
                                        <td>{!! $item->account_name != null ? $item->account_name : '<i class="fa-solid fa-x text-danger text-center"></i>' !!}</td>
                                        <td>{!! $item->account_number != null
                                            ? $item->account_number
                                            : '<i class="fa-solid fa-x text-danger text-center"></i>' !!}</td>
                                        <td><small>
                                                @if ($item->status == 'pending')
                                                    <p class=" text-warning">Admin ခွင့်ပြုချက်ကို <br> စောင့်ဆိုင်းနေသည်
                                                    </p>
                                                @elseif($item->status == 'active')
                                                    <p class=" text-success">အသုံးပြုနေသည်</p>
                                                @elseif($item->status == 'inactive')
                                                    <p class=" text-primary">အသုံးမပြုပါ</p>
                                                @elseif($item->status == 'rejected')
                                                    <p class=" text-danger">ငြင်းပယ်ထားသည်</p>
                                                @endif
                                            </small></td>
                                        <td>
                                            @if ($item->id)
                                                <a href="{{ route('farmer#editPayment', $item->id) }}"
                                                    class="btn btn-outline-secondary">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>

                                                {{-- <button class="btn btn-outline-danger"
                                                            onclick="DeleteData({{ $item->id }})">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button> --}}
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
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
                        text: "အကောင့် အချက်အလက်ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/farmer/payment/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection
