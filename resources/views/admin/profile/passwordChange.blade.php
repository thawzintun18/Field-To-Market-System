@extends('admin.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <div class="page-block">
                <div class="row align-items-center">
                    <div class="col-md-12">
                        <div class="page-header-title">
                            <h5 class="m-b-10">စကားဝှက် ပြောင်းလဲရန်</h5>
                        </div>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin#adminDashboard') }}">ပင်မစာမျက်နှာ</a></li>
                            <li class="breadcrumb-item" aria-current="page">စကားဝှက် ပြောင်းလဲရန်</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============================================================
                 Password Change Section
            ============================================================ -->

        <div class="password-change-card">

            <!-- Header -->
            <div class="password-card-header">

                <div class="password-header-icon">
                    <i class="ti ti-lock"></i>
                </div>

                <div>
                    <h4>စကားဝှက် ပြောင်းလဲရန်</h4>
                    <p>သင့်အကောင့်၏ လုံခြုံရေးအတွက် စကားဝှက်အသစ် ပြောင်းလဲနိုင်ပါသည်။</p>
                </div>

            </div>


            <!-- Form -->
            <form action="{{ route('profile#passwordChange') }}" method="POST">

                @csrf

                <div class="row g-4">


                    <!-- ====================================================
                             Old Password
                        ===================================================== -->

                    <div class="col-md-12">

                        <label class="password-input-label">
                            <i class="ti ti-lock"></i>
                            လက်ရှိ စကားဝှက်
                        </label>

                        <div class="password-input-wrapper">

                            <i class="ti ti-lock password-input-icon"></i>

                            <input type="password" name="old_password" id="oldPassword"
                                class="form-control password-input @error('old_password') is-invalid @enderror"
                                placeholder="လက်ရှိ စကားဝှက် ထည့်သွင်းပါ">

                            <button type="button" class="password-toggle" onclick="togglePassword('oldPassword', this)">

                                <i class="ti ti-eye"></i>

                            </button>

                        </div>

                        @error('old_password')
                            <div class="password-error">
                                <i class="ti ti-alert-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror

                    </div>



                    <!-- ====================================================
                             New Password
                        ===================================================== -->

                    <div class="col-md-6">

                        <label class="password-input-label">
                            <i class="ti ti-key"></i>
                            စကားဝှက်အသစ်
                        </label>

                        <div class="password-input-wrapper">

                            <i class="ti ti-key password-input-icon"></i>

                            <input type="password" name="new_password" id="newPassword"
                                class="form-control password-input @error('new_password') is-invalid @enderror"
                                placeholder="စကားဝှက်အသစ် ထည့်သွင်းပါ">

                            <button type="button" class="password-toggle" onclick="togglePassword('newPassword', this)">

                                <i class="ti ti-eye"></i>

                            </button>

                        </div>

                        @error('new_password')
                            <div class="password-error">
                                <i class="ti ti-alert-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror

                    </div>



                    <!-- ====================================================
                             Confirm Password
                        ===================================================== -->

                    <div class="col-md-6">

                        <label class="password-input-label">
                            <i class="ti ti-shield-check"></i>
                            စကားဝှက်အသစ် အတည်ပြုရန်
                        </label>

                        <div class="password-input-wrapper">

                            <i class="ti ti-shield-check password-input-icon"></i>

                            <input type="password" name="new_password_confirmation" id="confirmPassword"
                                class="form-control password-input @error('new_password_confirmation') is-invalid @enderror"
                                placeholder="စကားဝှက်အသစ်ကို ထပ်မံထည့်သွင်းပါ">

                            <button type="button" class="password-toggle"
                                onclick="togglePassword('confirmPassword', this)">

                                <i class="ti ti-eye"></i>

                            </button>

                        </div>

                        @error('new_password_confirmation')
                            <div class="password-error">
                                <i class="ti ti-alert-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror

                    </div>



                    <!-- ====================================================
                             Password Security Info
                        ===================================================== -->

                    <div class="col-12">

                        <div class="password-security-info">

                            <div class="security-info-icon">
                                <i class="ti ti-shield-lock"></i>
                            </div>

                            <div>
                                <strong>လုံခြုံရေး အကြံပြုချက်</strong>

                                <p>
                                    စကားဝှက်တွင် အက္ခရာကြီး၊ အက္ခရာသေး၊
                                    နံပါတ်နှင့် အထူးသင်္ကေတများ ပါဝင်စေရန် အကြံပြုပါသည်။
                                </p>
                            </div>

                        </div>

                    </div>



                    <!-- ====================================================
                             Submit Button
                        ===================================================== -->

                    <div class="col-12">

                        <div class="password-submit-area">

                            <button type="submit" class="password-submit-btn">

                                <span class="btn-icon">
                                    <i class="ti ti-lock-check"></i>
                                </span>

                                <span>
                                    စကားဝှက် ပြောင်းလဲမည်
                                </span>

                                <i class="ti ti-arrow-right btn-arrow"></i>

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>
    </div>
@endsection

@section('ShowPassword')
    <script>
        function togglePassword(inputId, button) {

            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');

            if (input.type === "password") {

                input.type = "text";

                icon.classList.remove('ti-eye');
                icon.classList.add('ti-eye-off');

            } else {

                input.type = "password";

                icon.classList.remove('ti-eye-off');
                icon.classList.add('ti-eye');

            }
        }
    </script>
@endsection
