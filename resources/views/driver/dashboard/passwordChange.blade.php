@extends('driver.layouts.main')
@section('css')
    <style>
        :root {
            --pw-navy: #344e63;
            --pw-navy-dark: #273d4e;

            --pw-teal: #3d8f8a;
            --pw-teal-light: #e9f5f3;

            --pw-purple: #7568a5;
            --pw-purple-light: #f1eef8;

            --pw-gold: #b88a3b;
            --pw-gold-light: #fbf5e8;

            --pw-blue: #5d82a0;
            --pw-blue-light: #edf4f8;

            --pw-rose: #b76d7d;
            --pw-rose-light: #faeef1;

            --pw-text: #293942;
            --pw-text-light: #718088;

            --pw-border: #e1e8eb;

            --pw-shadow: rgba(42, 60, 70, 0.08);
        }


        /* =========================================================
       MAIN SECTION
    ========================================================= */

        .password-change-section {
            padding: 5px 0 35px;
        }

        .password-change-section .container-fluid {
            padding-left: 0;
            padding-right: 0;
        }


        /* =========================================================
       MAIN SECURITY CARD
    ========================================================= */

        .password-security-card {
            position: relative;

            background: #ffffff;

            border: 1px solid var(--pw-border);

            border-radius: 24px;

            padding: 0;

            overflow: hidden;

            box-shadow:
                0 10px 35px var(--pw-shadow);
        }


        /* =========================================================
       HEADER
    ========================================================= */

        .password-card-header {
            position: relative;

            min-height: 145px;

            padding: 28px 32px;

            display: flex;

            align-items: center;

            justify-content: space-between;

            overflow: hidden;

            background:
                linear-gradient(135deg,
                    #344e63 0%,
                    #3d6b7a 52%,
                    #3d8f8a 100%);
        }


        /* Header decorative glow */

        .password-card-header::before {
            content: "";

            position: absolute;

            width: 230px;
            height: 230px;

            border-radius: 50%;

            right: 80px;
            top: -145px;

            background: rgba(255, 255, 255, 0.07);
        }

        .password-card-header::after {
            content: "";

            position: absolute;

            width: 150px;
            height: 150px;

            border-radius: 50%;

            right: -45px;
            bottom: -90px;

            background: rgba(255, 255, 255, 0.06);
        }


        /* =========================================================
       HEADER CONTENT
    ========================================================= */

        .password-header-content {
            position: relative;

            z-index: 2;

            display: flex;

            align-items: center;

            gap: 18px;
        }

        .password-header-icon {
            width: 65px;
            height: 65px;

            flex-shrink: 0;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 18px;

            color: #ffffff;

            background: rgba(255, 255, 255, 0.14);

            border: 1px solid rgba(255, 255, 255, 0.18);

            backdrop-filter: blur(5px);

            font-size: 28px;

            box-shadow:
                0 8px 20px rgba(0, 0, 0, 0.10);
        }


        /* =========================================================
       HEADER BADGE
    ========================================================= */

        .password-header-badge {
            display: inline-flex;

            align-items: center;

            gap: 6px;

            padding: 5px 10px;

            margin-bottom: 7px;

            border-radius: 20px;

            color: #f8dfaa;

            background: rgba(255, 255, 255, 0.10);

            border: 1px solid rgba(255, 255, 255, 0.13);

            font-size: 12px;

            font-weight: 700;
        }

        .password-header-badge i {
            font-size: 11px;
        }


        /* =========================================================
       HEADER TEXT
    ========================================================= */

        .password-card-header h4 {
            margin: 0 0 5px;

            color: #ffffff;

            font-size: 23px;

            font-weight: 700;

            letter-spacing: 0.2px;
        }

        .password-card-header p {
            margin: 0;

            color: rgba(255, 255, 255, 0.76);

            font-size: 14px;

            line-height: 1.7;
        }


        /* =========================================================
       HEADER KEY DECORATION
    ========================================================= */

        .password-header-decoration {
            position: relative;

            z-index: 2;

            width: 72px;
            height: 72px;

            flex-shrink: 0;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            color: rgba(255, 255, 255, 0.22);

            border: 1px solid rgba(255, 255, 255, 0.13);

            font-size: 31px;

            transform: rotate(-15deg);
        }


        /* =========================================================
       SECURITY NOTICE
    ========================================================= */

        .password-security-notice {
            margin: 25px 32px 5px;

            padding: 16px 18px;

            display: flex;

            align-items: flex-start;

            gap: 13px;

            border-radius: 15px;

            background: linear-gradient(135deg,
                    #edf6f5,
                    #f4f7f8);

            border: 1px solid #dceae9;
        }

        .security-notice-icon {
            width: 40px;
            height: 40px;

            flex-shrink: 0;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 11px;

            color: var(--pw-teal);

            background: var(--pw-teal-light);

            font-size: 18px;
        }

        .password-security-notice strong {
            display: block;

            margin-bottom: 3px;

            color: var(--pw-text);

            font-size: 15px;

            font-weight: 700;
        }

        .password-security-notice p {
            margin: 0;

            color: var(--pw-text-light);

            font-size: 14px;

            line-height: 1.7;
        }


        /* =========================================================
       FORM AREA
    ========================================================= */

        .password-security-card form {
            padding: 25px 32px 32px;
        }


        /* =========================================================
       LABEL
    ========================================================= */

        .password-input-label {
            display: flex;

            align-items: center;

            gap: 8px;

            margin-bottom: 9px;

            color: var(--pw-text);

            font-size: 15px;

            font-weight: 700;
        }

        .required-star {
            color: var(--pw-rose);

            font-size: 16px;
        }

        .password-label-icon {
            width: 27px;
            height: 27px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            border-radius: 8px;

            font-size: 12px;
        }

        .password-label-icon.old {
            color: var(--pw-blue);

            background: var(--pw-blue-light);
        }

        .password-label-icon.new {
            color: var(--pw-teal);

            background: var(--pw-teal-light);
        }

        .password-label-icon.confirm {
            color: var(--pw-purple);

            background: var(--pw-purple-light);
        }


        /* =========================================================
       INPUT WRAPPER
    ========================================================= */

        .password-input-wrapper {
            position: relative;
        }


        /* =========================================================
       INPUT ICON
    ========================================================= */

        .password-input-icon {
            position: absolute;

            left: 15px;

            top: 50%;

            transform: translateY(-50%);

            z-index: 3;

            color: #89969c;

            font-size: 15px;

            pointer-events: none;

            transition: 0.25s ease;
        }


        /* =========================================================
       INPUT
    ========================================================= */

        .password-input {
            height: 52px !important;

            padding-left: 44px !important;

            padding-right: 50px !important;

            border-radius: 12px !important;

            border: 1px solid #dce4e7 !important;

            background: #fbfcfc !important;

            color: var(--pw-text) !important;

            font-size: 15px !important;

            font-weight: 500;

            box-shadow: none !important;

            transition:
                border-color 0.25s ease,
                background 0.25s ease,
                box-shadow 0.25s ease;
        }

        .password-input::placeholder {
            color: #9aa6ab;

            font-size: 14px;
        }

        .password-input:hover {
            background: #ffffff !important;

            border-color: #c9d5da !important;
        }

        .password-input:focus {
            background: #ffffff !important;

            border-color: var(--pw-teal) !important;

            box-shadow:
                0 0 0 3px rgba(61, 143, 138, 0.10) !important;
        }

        .password-input-wrapper:focus-within .password-input-icon {
            color: var(--pw-teal);
        }


        /* =========================================================
       PASSWORD TOGGLE
    ========================================================= */

        .password-toggle {
            position: absolute;

            top: 50%;
            right: 13px;

            transform: translateY(-50%);

            width: 35px;
            height: 35px;

            display: flex;

            align-items: center;

            justify-content: center;

            border: 0;

            border-radius: 9px;

            background: transparent;

            color: #89969c;

            cursor: pointer;

            transition: 0.25s ease;
        }

        .password-toggle:hover {
            color: var(--pw-teal);

            background: var(--pw-teal-light);
        }

        .password-toggle i {
            font-size: 14px;
        }


        /* =========================================================
       ERROR
    ========================================================= */

        .password-error {
            display: flex;

            align-items: center;

            gap: 6px;

            margin-top: 7px;

            color: #b76d7d;

            font-size: 13px;

            font-weight: 600;
        }

        .password-error i {
            font-size: 12px;
        }


        /* =========================================================
       PASSWORD TIPS
    ========================================================= */

        .password-tips {
            padding: 17px 19px;

            border-radius: 15px;

            background: linear-gradient(135deg,
                    #f5f2fa,
                    #faf8fc);

            border: 1px solid #e6e0f0;
        }

        .password-tip-title {
            display: flex;

            align-items: center;

            gap: 8px;

            margin-bottom: 12px;

            color: #62578e;

            font-size: 14px;

            font-weight: 700;
        }

        .password-tip-title i {
            width: 29px;
            height: 29px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 8px;

            background: var(--pw-purple-light);

            color: var(--pw-purple);
        }


        /* =========================================================
       TIP LIST
    ========================================================= */

        .password-tip-list {
            display: flex;

            align-items: center;

            flex-wrap: wrap;

            gap: 10px 24px;
        }

        .password-tip-list span {
            display: inline-flex;

            align-items: center;

            gap: 7px;

            color: #68777e;

            font-size: 13px;

            font-weight: 500;
        }

        .password-tip-list span i {
            width: 20px;
            height: 20px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 50%;

            color: #3d8f8a;

            background: #e6f4f1;

            font-size: 9px;
        }


        /* =========================================================
       SUBMIT AREA
    ========================================================= */

        .password-submit-area {
            display: flex;

            justify-content: flex-end;

            padding-top: 3px;
        }


        /* =========================================================
       SUBMIT BUTTON
    ========================================================= */

        .password-update-btn {
            min-width: 245px;

            min-height: 53px;

            padding: 8px 12px 8px 9px;

            display: flex;

            align-items: center;

            gap: 10px;

            border: 0;

            border-radius: 13px;

            color: #ffffff;

            background: linear-gradient(135deg,
                    #344e63,
                    #3d8f8a);

            box-shadow:
                0 8px 18px rgba(52, 78, 99, 0.16);

            font-size: 15px;

            font-weight: 700;

            cursor: pointer;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }

        .password-update-btn:hover {
            color: #ffffff;

            transform: translateY(-2px);

            box-shadow:
                0 12px 25px rgba(52, 78, 99, 0.23);
        }

        .password-btn-icon {
            width: 38px;
            height: 38px;

            display: flex;

            align-items: center;

            justify-content: center;

            border-radius: 10px;

            background: rgba(255, 255, 255, 0.14);

            font-size: 15px;
        }

        .password-btn-arrow {
            margin-left: auto;

            margin-right: 5px;

            font-size: 14px;

            transition: transform 0.25s ease;
        }

        .password-update-btn:hover .password-btn-arrow {
            transform: translateX(4px);
        }


        /* =========================================================
       INVALID INPUT
    ========================================================= */

        .password-input.is-invalid {
            border-color: #d48b9a !important;

            background: #fffafb !important;
        }

        .password-input.is-invalid:focus {
            border-color: #c77a8a !important;

            box-shadow:
                0 0 0 3px rgba(183, 109, 125, 0.10) !important;
        }


        /* =========================================================
       BREADCRUMB
    ========================================================= */

        .breadcrumb .text-primary {
            color: var(--pw-teal) !important;
        }

        .breadcrumb .text-secondary {
            color: var(--pw-text-light) !important;
        }

        .breadcrumb .text-body {
            color: var(--pw-text) !important;
        }

        .breadcrumb .hover:hover {
            color: var(--pw-teal) !important;
        }


        /* =========================================================
       RESPONSIVE
    ========================================================= */

        @media (max-width: 767px) {

            .password-card-header {
                padding: 22px;

                min-height: auto;
            }

            .password-header-content {
                gap: 13px;
            }

            .password-header-icon {
                width: 52px;
                height: 52px;

                border-radius: 14px;

                font-size: 23px;
            }

            .password-card-header h4 {
                font-size: 19px;
            }

            .password-card-header p {
                font-size: 13px;
            }

            .password-header-decoration {
                display: none;
            }

            .password-security-notice {
                margin: 20px 20px 0;

                padding: 14px;
            }

            .password-security-card form {
                padding: 22px 20px 25px;
            }

            .password-security-card {
                border-radius: 18px;
            }

            .password-tip-list {
                flex-direction: column;

                align-items: flex-start;

                gap: 9px;
            }

            .password-submit-area {
                justify-content: stretch;
            }

            .password-update-btn {
                width: 100%;

                justify-content: flex-start;
            }
        }


        /* =========================================================
       SMALL MOBILE
    ========================================================= */

        @media (max-width: 480px) {

            .password-header-content {
                align-items: flex-start;
            }

            .password-header-badge {
                font-size: 10px;
            }

            .password-card-header h4 {
                font-size: 17px;
            }

            .password-card-header p {
                font-size: 12px;

                line-height: 1.6;
            }

            .password-input-label {
                font-size: 14px;
            }

            .password-input {
                height: 49px !important;

                font-size: 14px !important;
            }

            .password-update-btn {
                min-height: 50px;

                font-size: 14px;
            }
        }
    </style>
@endsection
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
                    <form action="{{ route('driver#passwordChange') }}" method="post" id="passwordChangeForm">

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

@section('js')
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
