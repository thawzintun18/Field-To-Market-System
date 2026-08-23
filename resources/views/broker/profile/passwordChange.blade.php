@extends('broker.layout.main')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4 mt-1">
            <h3 class="mb-0">
                စကားဝှက် ပြောင်းလဲရန်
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
                        <span class="text-secondary">
                            စကားဝှက် ပြောင်းလဲရန်
                        </span>
                    </li>
                </ol>
            </nav>
        </div>

        <div class="password-change-section">

            <div class="container-fluid">

                <div class="password-security-card">

                    {{-- =====================================================
                HEADER
            ====================================================== --}}
                    <div class="password-card-header">

                        <div class="password-header-content">

                            <div class="password-header-icon">
                                <i class="fa-solid fa-shield-halved"></i>
                            </div>

                            <div>
                                <span class="password-header-badge">
                                    <i class="fa-solid fa-lock"></i>
                                    Account Security
                                </span>

                                <h4>
                                    စကားဝှက် ပြောင်းလဲရန်
                                </h4>

                                <p>
                                    သင့်အကောင့်၏ လုံခြုံရေးအတွက်
                                    စကားဝှက်အသစ် ပြောင်းလဲနိုင်ပါသည်။
                                </p>
                            </div>

                        </div>

                        <div class="password-header-decoration">
                            <i class="fa-solid fa-key"></i>
                        </div>

                    </div>


                    {{-- =====================================================
                SECURITY NOTICE
            ====================================================== --}}
                    <div class="password-security-notice">

                        <div class="security-notice-icon">
                            <i class="fa-solid fa-circle-info"></i>
                        </div>

                        <div>
                            <strong>
                                လုံခြုံရေး အသိပေးချက်
                            </strong>

                            <p>
                                လက်ရှိစကားဝှက်ကို အရင်ထည့်သွင်းပြီး
                                စကားဝှက်အသစ်နှင့် အတည်ပြုစကားဝှက်ကို
                                တူညီစွာ ထည့်သွင်းပေးပါ။
                            </p>
                        </div>

                    </div>


                    {{-- =====================================================
                FORM
            ====================================================== --}}
                    <form action="{{ route('brokerProfile#passwordChange') }}" method="post" id="passwordChangeForm">

                        @csrf


                        <div class="row g-4">


                            {{-- =================================================
                        OLD PASSWORD
                    ================================================== --}}
                            <div class="col-12">

                                <label class="password-input-label">

                                    <span class="password-label-icon old">
                                        <i class="fa-solid fa-lock"></i>
                                    </span>

                                    လက်ရှိစကားဝှက်

                                    <span class="required-star">
                                        *
                                    </span>

                                </label>


                                <div class="password-input-wrapper">

                                    <i class="fa-solid fa-lock password-input-icon"></i>

                                    <input type="password" name="old_password" id="old_password"
                                        class="form-control password-input @error('old_password') is-invalid @enderror"
                                        placeholder="လက်ရှိစကားဝှက် ထည့်သွင်းပါ" autocomplete="current-password">

                                    <button type="button" class="password-toggle" data-target="old_password">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                </div>

                                @error('old_password')
                                    <div class="password-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- =================================================
                        NEW PASSWORD
                    ================================================== --}}
                            <div class="col-md-6">

                                <label class="password-input-label">

                                    <span class="password-label-icon new">
                                        <i class="fa-solid fa-key"></i>
                                    </span>

                                    စကားဝှက်အသစ်

                                    <span class="required-star">
                                        *
                                    </span>

                                </label>


                                <div class="password-input-wrapper">

                                    <i class="fa-solid fa-key password-input-icon"></i>

                                    <input type="password" name="new_password" id="new_password"
                                        class="form-control password-input @error('new_password') is-invalid @enderror"
                                        placeholder="စကားဝှက်အသစ် ထည့်သွင်းပါ" autocomplete="new-password">

                                    <button type="button" class="password-toggle" data-target="new_password">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                </div>

                                @error('new_password')
                                    <div class="password-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- =================================================
                        CONFIRM PASSWORD
                    ================================================== --}}
                            <div class="col-md-6">

                                <label class="password-input-label">

                                    <span class="password-label-icon confirm">
                                        <i class="fa-solid fa-circle-check"></i>
                                    </span>

                                    စကားဝှက် အတည်ပြုရန်

                                    <span class="required-star">
                                        *
                                    </span>

                                </label>


                                <div class="password-input-wrapper">

                                    <i class="fa-solid fa-circle-check password-input-icon"></i>

                                    <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                        class="form-control password-input @error('new_password_confirmation') is-invalid @enderror"
                                        placeholder="စကားဝှက်အသစ်ကို ထပ်မံထည့်ပါ" autocomplete="new-password">

                                    <button type="button" class="password-toggle" data-target="new_password_confirmation">

                                        <i class="fa-solid fa-eye"></i>

                                    </button>

                                </div>

                                @error('new_password_confirmation')
                                    <div class="password-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- =================================================
                        PASSWORD TIPS
                    ================================================== --}}
                            <div class="col-12">

                                <div class="password-tips">

                                    <div class="password-tip-title">

                                        <i class="fa-solid fa-shield-heart"></i>

                                        လုံခြုံသော စကားဝှက်အတွက်

                                    </div>


                                    <div class="password-tip-list">

                                        <span>
                                            <i class="fa-solid fa-check"></i>
                                            အက္ခရာများ အသုံးပြုပါ
                                        </span>

                                        <span>
                                            <i class="fa-solid fa-check"></i>
                                            နံပါတ်များ ထည့်သွင်းပါ
                                        </span>

                                        <span>
                                            <i class="fa-solid fa-check"></i>
                                            အထူးအက္ခရာများ အသုံးပြုပါ
                                        </span>

                                    </div>

                                </div>

                            </div>


                            {{-- =================================================
                        SUBMIT BUTTON
                    ================================================== --}}
                            <div class="col-12">

                                <div class="password-submit-area">

                                    <button type="submit" class="password-update-btn">

                                        <span class="password-btn-icon">
                                            <i class="fa-solid fa-lock-open"></i>
                                        </span>

                                        <span>
                                            စကားဝှက် ပြောင်းလဲရန်
                                        </span>

                                        <i class="fa-solid fa-arrow-right password-btn-arrow"></i>

                                    </button>

                                </div>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>
@endsection

@section('PasswordHide')
    <script>
        document.querySelectorAll('.password-toggle').forEach(button => {

            button.addEventListener('click', function() {

                const targetId = this.dataset.target;

                const input =
                    document.getElementById(targetId);

                const icon =
                    this.querySelector('i');

                if (!input) return;


                if (input.type === 'password') {

                    input.type = 'text';

                    icon.classList.remove('fa-eye');

                    icon.classList.add('fa-eye-slash');

                } else {

                    input.type = 'password';

                    icon.classList.remove('fa-eye-slash');

                    icon.classList.add('fa-eye');

                }

            });

        });
    </script>
@endsection
