@extends('authentication.layout.main')


@section('content')
    <div class="register_box">

        <div class=" w-100">
            <div class="d-flex justify-content-center">
                <div class="">
                    <div class="d-flex justify-content-center">
                        <img src="{{ asset('Image/logo.jpg') }}" class=" img-profile" width="200px" height="110px"
                            alt="">
                    </div>
                    <h2 class="header">Field To Market System</h2>
                    <h5 class="title">ဆက်လက်အသုံးပြုလိုသော အကောင့်အမျိုးအစားကို ရွေးချယ်ပါ</h5>
                </div>
            </div>

            {{-- <div class=" mx-3 my-3 overflow-y-auto" style="height: 300px">
                @if ($redirect)
                    <div class=" card shadow-sm bg-transparent border border-1 border-white my-2">
                        <div class="card-body ">
                            <div class="d-flex">
                                <div class="">
                                    <img src=" {{ asset('Image/farm1.jpg') }} " class=" rounded-3" width="130px"
                                        height="100px" alt="">
                                </div>
                                <div class=" row">
                                    <div class="col-8">
                                        <h5 class=" fw-bold m-2 text-white">တောင်သူအဖြစ် ဝင်ရောက်မည်</h5>
                                        <span class=" ms-2 mt-3 text-white">စိုက်ပျိုးမြေများ၊ သီးနှံများနှင့် လယ်ယာဆိုင်ရာ
                                            ဝန်ဆောင်မှုများကို စီမံရန်။</span>
                                    </div>
                                    <div class="col-4">
                                        <div class="d-flex justify-content-center">
                                            <button class=" btn btn-outline-danger text-white mx-3"
                                                onclick="FarmerDeleteData({{ Auth::user()->id }} , 1)">
                                                <i class="fa-solid fa-trash me-2"></i>
                                                ဖျက်ရန်
                                            </button>
                                        </div>
                                        <a href="{{ route('switch.farmer') }}"
                                            class="btn btn-outline-primary text-white mx-3 mt-3">
                                            တောင်သူအဖြစ် ဝင်ရောက်ရန်
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($station)
                    <div class=" card shadow-sm bg-transparent border border-1 border-white my-2">
                        <div class="card-body ">
                            <div class="d-flex">
                                <div class="">
                                    <img src=" {{ asset('Image/Broker.jpg') }} " class=" rounded-3" width="130px"
                                        height="100px" alt="">
                                </div>
                                <div class=" row">
                                    <div class="col-8">
                                        <h5 class=" fw-bold m-2 text-white">အဝယ်ဒိုင်အဖြစ် ဝင်ရောက်မည်</h5>
                                        <span class=" ms-2 mt-3 text-white">အဝယ်ဒိုင်လုပ်ငန်း၊ ဝယ်ယူမှုများနှင့်
                                            ဆိုင်ရာလုပ်ဆောင်ချက်များကို စီမံရန်။</span>
                                    </div>
                                    <div class="col-4 ">
                                        <div class="d-flex justify-content-center">
                                            <button class=" btn btn-outline-danger text-white mx-3"
                                                onclick="BrokerDeleteData({{ $station->owner_user_id }} , 2)">
                                                <i class="fa-solid fa-trash me-2"></i>
                                                ဖျက်ရန်
                                            </button>
                                        </div>
                                        @if ($station->status == 'active')
                                            <a href="{{ route('switch.broker') }}"
                                                class="btn btn-outline-primary text-white mx-3 mt-3">
                                                အဝယ်ဒိုင်အဖြစ် ဝင်ရောက်ရန်
                                            </a>
                                        @else
                                            <p class=" btn btn-outline-primary text-white mt-4 mx-3"> သင်၏ အကောင့်အား Admin
                                                မှစစ်ဆေးနေဆဲ </p>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($buyer)
                    <div class=" card shadow-sm bg-transparent border border-1 border-white my-2">
                        <div class="card-body ">
                            <div class="d-flex">
                                <div class="">
                                    <img src=" {{ asset('Image/Buyer.jpg') }} " class=" rounded-3" width="130px"
                                        height="100px" alt="">
                                </div>
                                <div class=" row">
                                    <div class="col-8">
                                        <h5 class=" fw-bold m-2 text-white">ကုမ္ပဏီအဖြစ် ဝင်ရောက်မည်</h5>
                                        <span class=" ms-2 mt-3 text-white">ကုမ္ပဏီအကောင့်ဖြင့် သီးနှံဝယ်ယူမှုများ၊
                                            အော်ဒါများနှင့်
                                            ကုန်သွယ်ရေးဆိုင်ရာ လုပ်ငန်းများကို စီမံနိုင်ပါသည်။</span>
                                    </div>
                                    <div class="col-4 ">
                                        <div class="d-flex justify-content-center">
                                            <button class=" btn btn-outline-danger text-white mx-3"
                                                onclick="BuyerDeleteData({{ $buyer->user_id }} , 3)">
                                                <i class="fa-solid fa-trash me-2"></i>
                                                ဖျက်ရန်
                                            </button>
                                        </div>
                                        @if ($buyer->status == 'active')
                                            <a href="{{ route('switch.buyer') }}"
                                                class="btn btn-outline-primary text-white mx-3 mt-3">
                                                ကုမ္ပဏီအဖြစ် ဝင်ရောက်ရန်
                                            </a>
                                        @else
                                            <p class=" btn btn-outline-primary text-white mt-4 mx-3"> သင်၏ အကောင့်အား Admin
                                                မှစစ်ဆေးနေဆဲ </p>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                @if ($driver)
                    <div class=" card shadow-sm bg-transparent border border-1 border-white my-2">
                        <div class="card-body ">
                            <div class="d-flex">
                                <div class="">
                                    <img src=" {{ asset('Image/Buyer.jpg') }} " class=" rounded-3" width="130px"
                                        height="100px" alt="">
                                </div>
                                <div class=" row">
                                    <div class="col-8">
                                        <h5 class=" fw-bold m-2 text-white">ယာဉ်မောင်းသူအဖြစ် ဝင်ရောက်မည်</h5>
                                        <span class=" ms-2 mt-3 text-white">ယာဉ်မောင်းသူအကောင့်ဖြင့်
                                            အော်ဒါများနှင့်
                                            ကုန်သွယ်ရေးဆိုင်ရာ လုပ်ငန်းများကို စီမံနိုင်ပါသည်။</span>
                                    </div>
                                    <div class="col-4 ">
                                        <div class="d-flex justify-content-center">
                                            <button class=" btn btn-outline-danger text-white mx-3"
                                                onclick="DriverDeleteData({{ $driver->user_id }} , 3)">
                                                <i class="fa-solid fa-trash me-2"></i>
                                                ဖျက်ရန်
                                            </button>
                                        </div>
                                        @if ($driver->status == 'approved')
                                            <a href="{{ route('switch.driver') }}"
                                                class="btn btn-outline-primary text-white mx-3 mt-3">
                                                ယာဉ်မောင်းသူအဖြစ် ဝင်ရောက်ရန်
                                            </a>
                                        @else
                                            <p class=" btn btn-outline-primary text-white mt-4 mx-3"> သင်၏ အကောင့်အား Admin
                                                မှစစ်ဆေးနေဆဲ </p>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

            </div> --}}


            <div class="role-scroll-area mx-3 my-3">

                {{-- =====================================================
        FARMER
    ====================================================== --}}
                @if ($redirect)
                    <div class="role-card farmer-role my-3">

                        <div class="role-card-bg"></div>

                        <div class="role-card-content">

                            <div class="role-image-wrap">

                                <img src="{{ asset('Image/farm1.jpg') }}" class="role-image" alt="Farmer">

                                <div class="role-image-icon">
                                    <i class="fa-solid fa-seedling"></i>
                                </div>

                            </div>


                            <div class="role-info">

                                <div class="role-badge">
                                    <i class="fa-solid fa-leaf"></i>
                                    Farmer Account
                                </div>

                                <h5 class="role-title">
                                    တောင်သူအဖြစ် ဝင်ရောက်မည်
                                </h5>

                                <p class="role-description">
                                    စိုက်ပျိုးမြေများ၊ သီးနှံများနှင့်
                                    လယ်ယာဆိုင်ရာ ဝန်ဆောင်မှုများကို စီမံရန်။
                                </p>

                            </div>


                            <div class="role-actions">

                                <button class="delete-role-btn py-md-0 py-2" onclick="FarmerDeleteData({{ Auth::user()->id }} , 1)">

                                    <i class="fa-solid fa-trash-can"></i>

                                    <span>ဖျက်ရန်</span>

                                </button>


                                <a href="{{ route('switch.farmer') }}" class="enter-role-btn farmer-btn py-md-0 py-2">

                                    <span>တောင်သူအဖြစ် ဝင်ရောက်ရန်</span>

                                    <i class="fa-solid fa-arrow-right"></i>

                                </a>

                            </div>

                        </div>

                    </div>
                @endif


                {{-- =====================================================
        BROKER / STATION
    ====================================================== --}}
                @if ($station)
                    <div class="role-card broker-role my-3">

                        <div class="role-card-bg"></div>

                        <div class="role-card-content">

                            <div class="role-image-wrap">

                                <img src="{{ asset('Image/Broker.jpg') }}" class="role-image" alt="Broker">

                                <div class="role-image-icon">
                                    <i class="fa-solid fa-store"></i>
                                </div>

                            </div>


                            <div class="role-info">

                                <div class="role-badge">
                                    <i class="fa-solid fa-shop"></i>
                                    Broker Account
                                </div>

                                <h5 class="role-title">
                                    အဝယ်ဒိုင်အဖြစ် ဝင်ရောက်မည်
                                </h5>

                                <p class="role-description">
                                    အဝယ်ဒိုင်လုပ်ငန်း၊ ဝယ်ယူမှုများနှင့်
                                    ဆိုင်ရာလုပ်ဆောင်ချက်များကို စီမံရန်။
                                </p>

                            </div>


                            <div class="role-actions">

                                <button class="delete-role-btn py-md-0 py-2"
                                    onclick="BrokerDeleteData({{ $station->owner_user_id }} , 2)">

                                    <i class="fa-solid fa-trash-can"></i>

                                    <span>ဖျက်ရန်</span>

                                </button>


                                @if ($station->status == 'active')
                                    <a href="{{ route('switch.broker') }}" class="enter-role-btn broker-btn py-md-0 py-2">

                                        <span>အဝယ်ဒိုင်အဖြစ် ဝင်ရောက်ရန်</span>

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </a>
                                @else
                                    <div class="pending-role-btn">

                                        <i class="fa-solid fa-hourglass-half"></i>

                                        <span>
                                            သင်၏ အကောင့်အား Admin မှ စစ်ဆေးနေဆဲ
                                        </span>

                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>
                @endif


                {{-- =====================================================
        BUYER
    ====================================================== --}}
                @if ($buyer)
                    <div class="role-card buyer-role my-3">

                        <div class="role-card-bg"></div>

                        <div class="role-card-content">

                            <div class="role-image-wrap">

                                <img src="{{ asset('Image/Buyer.jpg') }}" class="role-image" alt="Buyer">

                                <div class="role-image-icon">
                                    <i class="fa-solid fa-building"></i>
                                </div>

                            </div>


                            <div class="role-info">

                                <div class="role-badge">
                                    <i class="fa-solid fa-building"></i>
                                    Company Account
                                </div>

                                <h5 class="role-title">
                                    ကုမ္ပဏီအဖြစ် ဝင်ရောက်မည်
                                </h5>

                                <p class="role-description">
                                    ကုမ္ပဏီအကောင့်ဖြင့် သီးနှံဝယ်ယူမှုများ၊
                                    အော်ဒါများနှင့် ကုန်သွယ်ရေးဆိုင်ရာ
                                    လုပ်ငန်းများကို စီမံနိုင်ပါသည်။
                                </p>

                            </div>


                            <div class="role-actions">

                                <button class="delete-role-btn py-md-0 py-2" onclick="BuyerDeleteData({{ $buyer->user_id }} , 3)">

                                    <i class="fa-solid fa-trash-can"></i>

                                    <span>ဖျက်ရန်</span>

                                </button>


                                @if ($buyer->status == 'active')
                                    <a href="{{ route('switch.buyer') }}" class="enter-role-btn buyer-btn py-md-0 py-2">

                                        <span>ကုမ္ပဏီအဖြစ် ဝင်ရောက်ရန်</span>

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </a>
                                @else
                                    <div class="pending-role-btn">

                                        <i class="fa-solid fa-hourglass-half"></i>

                                        <span>
                                            သင်၏ အကောင့်အား Admin မှ စစ်ဆေးနေဆဲ
                                        </span>

                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>
                @endif


                {{-- =====================================================
        DRIVER
    ====================================================== --}}
                @if ($driver)
                    <div class="role-card driver-role my-3">

                        <div class="role-card-bg"></div>

                        <div class="role-card-content">

                            <div class="role-image-wrap">

                                <img src="{{ asset('Image/Buyer.jpg') }}" class="role-image" alt="Driver">

                                <div class="role-image-icon">
                                    <i class="fa-solid fa-truck-fast"></i>
                                </div>

                            </div>


                            <div class="role-info">

                                <div class="role-badge">
                                    <i class="fa-solid fa-truck"></i>
                                    Driver Account
                                </div>

                                <h5 class="role-title">
                                    ယာဉ်မောင်းသူအဖြစ် ဝင်ရောက်မည်
                                </h5>

                                <p class="role-description">
                                    ယာဉ်မောင်းသူအကောင့်ဖြင့် အော်ဒါများနှင့်
                                    ကုန်သွယ်ရေးဆိုင်ရာ လုပ်ငန်းများကို စီမံနိုင်ပါသည်။
                                </p>

                            </div>


                            <div class="role-actions">

                                <button class="delete-role-btn py-md-0 py-2" onclick="DriverDeleteData({{ $driver->user_id }} , 3)">

                                    <i class="fa-solid fa-trash-can"></i>

                                    <span>ဖျက်ရန်</span>

                                </button>


                                @if ($driver->status == 'approved')
                                    <a href="{{ route('switch.driver') }}" class="enter-role-btn driver-btn py-md-0 py-2">

                                        <span>ယာဉ်မောင်းသူအဖြစ် ဝင်ရောက်ရန်</span>

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </a>
                                @else
                                    <div class="pending-role-btn">

                                        <i class="fa-solid fa-hourglass-half"></i>

                                        <span>
                                            သင်၏ အကောင့်အား Admin မှ စစ်ဆေးနေဆဲ
                                        </span>

                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>
                @endif

            </div>



        </div>
    </div>
@endsection

@section('DeleteData')
    <script>
        function FarmerDeleteData(userId, roleId) {
            Swal.fire({
                title: "ဤအကောင့်အမျိုးအစားကို ဖျက်ရန် သေချာပါသလား?",
                text: "ဖျက်ပြီးပါက ဤအကောင့်အမျိုးအစားဖြင့် ဝင်ရောက်အသုံးပြုနိုင်တော့မည် မဟုတ်ပါ။",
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
                        text: "အကောင့်အမျိုးအစားကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/authentication/farmerdelete/' + userId + '/' + roleId;
                    });

                }

            });
        }

        function BrokerDeleteData(userId, roleId) {
            Swal.fire({
                title: "ဤအကောင့်အမျိုးအစားကို ဖျက်ရန် သေချာပါသလား?",
                text: "ဖျက်ပြီးပါက ဤအကောင့်အမျိုးအစားဖြင့် ဝင်ရောက်အသုံးပြုနိုင်တော့မည် မဟုတ်ပါ။",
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
                        text: "အကောင့်အမျိုးအစားကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/authentication/brokerdelete/' + userId + '/' + roleId;
                    });

                }

            });
        }

        function BuyerDeleteData(userId, roleId) {
            Swal.fire({
                title: "ဤအကောင့်အမျိုးအစားကို ဖျက်ရန် သေချာပါသလား?",
                text: "ဖျက်ပြီးပါက ဤအကောင့်အမျိုးအစားဖြင့် ဝင်ရောက်အသုံးပြုနိုင်တော့မည် မဟုတ်ပါ။",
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
                        text: "အကောင့်အမျိုးအစားကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/authentication/buyerdelete/' + userId + '/' + roleId;
                    });

                }

            });
        }

        function DriverDeleteData(userId, roleId) {
            Swal.fire({
                title: "ဤအကောင့်အမျိုးအစားကို ဖျက်ရန် သေချာပါသလား?",
                text: "ဖျက်ပြီးပါက ဤအကောင့်အမျိုးအစားဖြင့် ဝင်ရောက်အသုံးပြုနိုင်တော့မည် မဟုတ်ပါ။",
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
                        text: "အကောင့်အမျိုးအစားကို အောင်မြင်စွာ ဖျက်ပြီးပါပြီ။",
                        icon: "success"
                    }).then(() => {
                        location.href = '/authentication/driverdelete/' + userId + '/' + roleId;
                    });

                }

            });
        }
    </script>
@endsection
