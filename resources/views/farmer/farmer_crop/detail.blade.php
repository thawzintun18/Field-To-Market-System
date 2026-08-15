@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-between my-5">
            <div class="">
                <div class="">
                    <h3 class=" fw-bold ">သီးနှံစိုက်ပျိုးမှု အသေးစိတ်အချက်အလက်များ</h3>
                </div>
                <div class=" d-flex justify-content-start gap-2 mt-3">
                    <a href="{{ route('farmer-crop#list') }}">သီးနှံစိုက်ပျိုးမှုစာရင်း</a>
                    <i class="fa-solid fa-arrow-right mt-1 text-primary"></i>
                    <a href="{{ route('farmer-crop#detail', $farmer_crop[0]->id) }}">သီးနှံစိုက်ပျိုးမှု
                        အသေးစိတ်ကြည့်ရှုရန်</a>
                </div>
            </div>
            <div class=" d-flex justify-content-end mt-1">
                <div class=""><a href="{{ route('farmer-crop#list') }}"
                        class=" btn btn-success rounded-5 px-3">နောက်သို့</a></div>
            </div>
        </div>

        <div class="row my-3">
            <div class="col-md-10 offset-md-1">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-5">
                                <img src="{{ asset('FarmerImages/' . $farmer_crop[0]->image) }}"
                                    class=" img-thumbnail w-100 my-3" height="200px" alt="">

                                <div class="card mt-3">
                                    <div class="card-body">
                                        <div class="row my-3">
                                            <div class="col-md-6">
                                                <h5 class=" text-md-start text-center">စိုက်ပျိုးထားသော သီးနှံ</h5>
                                            </div>
                                            <div class="col-md-6">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $farmer_crop[0]->name }} </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="row mt-3">
                                    <div class="col-md-4 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">လတ္တီကျု</h5>
                                                <p class=" text-center fs-5 fw-bold"> {{ $farmer_crop[0]->latitude }} ° N
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">လောင်ဂျီကျု</h5>
                                                <p class=" text-center fs-5 fw-bold"> {{ $farmer_crop[0]->longitude }} ° E
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">စိုက်ပျိုးမြေဧက</h5>
                                                <p class=" text-center fs-5 fw-bold mt-1">
                                                    {{ $farmer_crop[0]->farm_size_acre }} ဧက</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="row mt-3">
                                    {{-- <div class="col-md-4 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">စိုက်ပျိုးထားသော သီးနှံ</h5>
                                                <p class=" text-center fs-5 fw-bold"> {{ $farmer_crop[0]->name }} ° N</p>
                                            </div>
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">စိုက်ပျိုးသည့်ရက်စွဲ</h5>
                                                <p class=" text-center fs-5 fw-bold"> {{ $farmer_crop[0]->planting_date }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-md-0 mt-2">
                                        <div class="card">
                                            <div class="card-body">
                                                <h5 class=" text-center">ခန့်မှန်းရိတ်သိမ်းမည့်ရက်စွဲ</h5>
                                                <p class=" text-center fs-5 fw-bold mt-1">
                                                    {{ $farmer_crop[0]->estimated_harvest_date }} </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card mt-3">
                                    <div class="card-body">
                                        <div class="row my-3">
                                            <div class="col-md-4">
                                                <h5 class=" text-md-start text-center">စုစုပေါင်းသီးနှံအထွက်ပမာဏ</h5>
                                            </div>
                                            <div class="col-md-8">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $farmer_crop[0]->total_quantity == null ? 'မရှိသေးပါ' : $farmer_crop[0]->total_quantity }}
                                                    @if ($farmer_crop[0]->unit == 'basket')
                                                        တင်း
                                                    @elseif ($farmer_crop[0]->unit == 'viss')
                                                        ပိဿာ
                                                    @elseif ($farmer_crop[0]->unit == 'kg')
                                                        ကီလိုဂရမ်
                                                    @elseif ($farmer_crop[0]->unit == 'ton')
                                                        တန်
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row my-3">
                                            <div class="col-md-4">
                                                <h5 class=" text-md-start text-center">တိုင်းဒေသကြီး</h5>
                                            </div>
                                            <div class="col-md-8">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $farmer_crop[0]->region }} </p>
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="row my-3">
                                            <div class="col-md-4">
                                                <h5 class=" text-md-start text-center">စိုက်ပျိုးမြေ၏နေရာ</h5>
                                            </div>
                                            <div class="col-md-8">
                                                <p class=" text-md-start text-center mt-md-0 fs-5 mt-3 fw-bold">
                                                    {{ $farmer_crop[0]->address }} </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card  mt-3">
                    <div class="row">
                        <div class="d-flex justify-content-center my-3">
                            <h3>စိုက်ပျိုးမြေအတွက်ကုန်ကျစရိတ်မှတ်တမ်း</h3>
                        </div>

                        <div class="table-section col">
                            <div class="purchase-table-wrapper">
                                <table class="purchase-table">

                                    <thead>
                                        <tr>
                                            <th class="col-owner">အမျိုးအစား</th>
                                            <th class="col-station">အသေးစိတ်</th>
                                            <th class="col-farm">ကုန်ကျငွေ</th>
                                            <th class="col-crop">ကုန်ကျသည့်ရက်</th>
                                            <th class="col-weight">ဘောင်ချာပုံ</th>
                                            <th class="col-action">လုပ်ဆောင်ချက်</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @if ($cropExpense->count() > 0)
                                            @foreach ($cropExpense as $item)
                                                <tr>
                                                    <td>{!! $item->expense_type != null ? $item->expense_type : '<i class="fa-solid fa-x text-danger text-center"></i>' !!}</td>
                                                    <td>{!! $item->description != null ? $item->description : '<i class="fa-solid fa-x text-danger text-center"></i>' !!}</td>
                                                    <td>{!! $item->amount != null ? $item->amount : '<i class="fa-solid fa-x text-danger text-center"></i>' !!} ကျပ်</td>
                                                    <td><small>{!! $item->expense_date != null ? $item->expense_date : '<i class="fa-solid fa-x text-danger text-center"></i>' !!}</small></td>

                                                    <td>
                                                        <img class="receipt-thumbnail"
                                                            src="{{ asset($item->receipt_image != null ? '/CropExpenseReceiptImages/' . $item->receipt_image : '/default/receiptdefault.png') }}"
                                                            alt="ဘောင်ချာပုံ">
                                                    </td>

                                                    <td>
                                                        @if ($item->id)
                                                            <a href="{{ route('farmer#editCropExpense', $item->id) }}"
                                                                class="btn btn-outline-secondary">
                                                                <i class="fa-solid fa-pen-to-square"></i>
                                                            </a>

                                                            <button class="btn btn-outline-danger"
                                                                onclick="DeleteData({{ $item->id }})">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="9" class="empty-data">
                                                    ကုန်ကျစရိတ် မရှိသေးပါ။
                                                </td>
                                            </tr>
                                        @endif

                                    </tbody>

                                </table>
                            </div>
                        </div>

                        <div class="d-md-flex justify-content-md-between mt-2">
                            <div class="">
                                <p class=" text-primary">စုစုပေါင်းကုန်ကျစရိတ် - {{ $totalExpense }} ကျပ်</p>
                            </div>
                            <div class="">
                                <span>{{ $cropExpense->links() }}</span>
                            </div>
                        </div>

                        <!-- Receipt Image Modal -->
                        <div id="receiptImageModal" class="receipt-image-modal">

                            <span class="receipt-modal-close">&times;</span>

                            <img id="receiptImagePreview" class="receipt-image-preview" src=""
                                alt="ဘောင်ချာပုံ">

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
                        text: "ကုန်ကျစရိတ် အချက်အလက်ကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/farmer/cropExpense/delete/' + id;
                    });

                }

            });
        }
    </script>
@endsection

@section('JS-content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // =========================================
            // Get Elements
            // =========================================

            const receiptImages =
                document.querySelectorAll('.receipt-thumbnail');

            const modal =
                document.getElementById('receiptImageModal');

            const previewImage =
                document.getElementById('receiptImagePreview');

            const closeButton =
                document.querySelector('.receipt-modal-close');


            // =========================================
            // Open Image
            // =========================================

            receiptImages.forEach(function(image) {

                image.addEventListener('click', function() {

                    // Get clicked image source
                    previewImage.src = this.src;

                    // Show modal
                    modal.style.display = 'flex';

                    // Prevent background scrolling
                    document.body.style.overflow = 'hidden';

                });

            });


            // =========================================
            // Close Button
            // =========================================

            closeButton.addEventListener('click', function() {

                closeReceiptImage();

            });


            // =========================================
            // Click Outside Image
            // =========================================

            modal.addEventListener('click', function(event) {

                if (event.target === modal) {

                    closeReceiptImage();

                }

            });


            // =========================================
            // ESC Key
            // =========================================

            document.addEventListener('keydown', function(event) {

                if (event.key === 'Escape') {

                    closeReceiptImage();

                }

            });


            // =========================================
            // Close Function
            // =========================================

            function closeReceiptImage() {

                modal.style.display = 'none';

                previewImage.src = '';

                // Enable scrolling again
                document.body.style.overflow = '';

            }

        });
    </script>
@endsection
