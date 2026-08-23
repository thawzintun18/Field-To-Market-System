@extends('farmer.layout.main')

@section('content')
    <div class="container">
        <div class="d-md-flex justify-content-start my-5">
            <div class="d-flex justify-content-start">
                <h3 class=" fw-bold">စကားဝှက် ပြောင်းလဲရန်</h3>
            </div>
        </div>

        <div class="farmer-password-page">

            <div class="container py-5">

                <div class="password-wrapper">

                    {{-- =========================================
                LEFT SIDE - SECURITY INFO
            ========================================== --}}
                    <div class="password-info-panel">

                        <div class="security-icon">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>

                        <span class="security-badge">
                            <i class="fa-solid fa-lock"></i>
                            လုံခြုံရေး
                        </span>

                        <h2>
                            စကားဝှက်<br>
                            <span>ပြောင်းလဲရန်</span>
                        </h2>

                        <p>
                            သင့်အကောင့်ကို ပိုမိုလုံခြုံစေရန်
                            လက်ရှိစကားဝှက်ကို အတည်ပြုပြီး
                            စကားဝှက်အသစ် ပြောင်းလဲနိုင်ပါသည်။
                        </p>


                        <div class="security-list">

                            <div class="security-item">

                                <div class="security-item-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>

                                <span>
                                    ခန့်မှန်းရခက်သော စကားဝှက်အသုံးပြုပါ
                                </span>

                            </div>


                            <div class="security-item">

                                <div class="security-item-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>

                                <span>
                                    အက္ခရာနှင့် နံပါတ်များကို ပေါင်းစပ်အသုံးပြုပါ
                                </span>

                            </div>


                            <div class="security-item">

                                <div class="security-item-icon">
                                    <i class="fa-solid fa-check"></i>
                                </div>

                                <span>
                                    အခြားသူများနှင့် စကားဝှက်မမျှဝေပါနှင့်
                                </span>

                            </div>

                        </div>


                        <div class="security-decoration decoration-one"></div>
                        <div class="security-decoration decoration-two"></div>

                    </div>


                    {{-- =========================================
                RIGHT SIDE - PASSWORD FORM
            ========================================== --}}
                    <div class="password-form-panel">

                        <div class="password-form-header">

                            <div class="form-header-icon">
                                <i class="fa-solid fa-key"></i>
                            </div>

                            <div>

                                <h4>
                                    စကားဝှက်ပြောင်းလဲရန်
                                </h4>

                                <p>
                                    သင့်အကောင့်၏ စကားဝှက်ကို ပြောင်းလဲပါ
                                </p>

                            </div>

                        </div>


                        <form action="{{ route('farmerProfile#passwordChange') }}" method="POST" id="changePasswordForm">

                            @csrf


                            {{-- =================================
                        OLD PASSWORD
                    ================================== --}}
                            <div class="password-input-group">

                                <label for="old_password" class="password-label">

                                    <span>

                                        <i class="fa-solid fa-lock"></i>

                                        လက်ရှိစကားဝှက်

                                    </span>

                                    <small>
                                        လိုအပ်သည်
                                    </small>

                                </label>


                                <div class="password-input-wrapper">

                                    <i class="fa-solid fa-lock input-left-icon"></i>

                                    <input type="password" name="old_password" id="old_password" class="password-input"
                                        placeholder="လက်ရှိစကားဝှက်ထည့်ပါ" autocomplete="current-password" required>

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


                            {{-- =================================
                        NEW PASSWORD
                    ================================== --}}
                            <div class="password-input-group">

                                <label for="new_password" class="password-label">

                                    <span>

                                        <i class="fa-solid fa-key"></i>

                                        စကားဝှက်အသစ်

                                    </span>

                                    <small>
                                        လိုအပ်သည်
                                    </small>

                                </label>


                                <div class="password-input-wrapper">

                                    <i class="fa-solid fa-key input-left-icon"></i>

                                    <input type="password" name="new_password" id="new_password" class="password-input"
                                        placeholder="စကားဝှက်အသစ်ထည့်ပါ" autocomplete="new-password" required>

                                    <button type="button" class="password-toggle" data-target="new_password">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                </div>


                                {{-- PASSWORD STRENGTH --}}
                                <div class="password-strength" id="passwordStrength">

                                    <div class="strength-bars">

                                        <span></span>
                                        <span></span>
                                        <span></span>
                                        <span></span>

                                    </div>

                                    <span class="strength-text" id="strengthText">
                                        စကားဝှက်ခိုင်မာမှု
                                    </span>

                                </div>


                                @error('new_password')
                                    <div class="password-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- =================================
                        CONFIRM PASSWORD
                    ================================== --}}
                            <div class="password-input-group">

                                <label for="new_password_confirmation" class="password-label">

                                    <span>

                                        <i class="fa-solid fa-circle-check"></i>

                                        စကားဝှက်အသစ် အတည်ပြုရန်

                                    </span>

                                    <small>
                                        လိုအပ်သည်
                                    </small>

                                </label>


                                <div class="password-input-wrapper">

                                    <i class="fa-solid fa-circle-check input-left-icon"></i>

                                    <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                        class="password-input" placeholder="စကားဝှက်အသစ်ကို ထပ်မံထည့်ပါ"
                                        autocomplete="new-password" required>

                                    <button type="button" class="password-toggle" data-target="new_password_confirmation">
                                        <i class="fa-solid fa-eye"></i>
                                    </button>

                                </div>


                                <div class="password-match" id="passwordMatch"></div>


                                @error('new_password_confirmation')
                                    <div class="password-error">
                                        <i class="fa-solid fa-circle-exclamation"></i>
                                        {{ $message }}
                                    </div>
                                @enderror

                            </div>


                            {{-- =================================
                        SUBMIT
                    ================================== --}}
                            <div class="password-submit-area">

                                <button type="submit" class="change-password-btn">

                                    <span class="btn-content">

                                        <i class="fa-solid fa-shield-halved"></i>

                                        စကားဝှက်ပြောင်းလဲရန်

                                    </span>

                                    <span class="btn-arrow">

                                        <i class="fa-solid fa-arrow-right"></i>

                                    </span>

                                </button>

                            </div>


                            {{-- SECURITY FOOTER --}}
                            <div class="password-footer">

                                <i class="fa-solid fa-shield-check"></i>

                                <span>
                                    သင့်စကားဝှက်ကို လုံခြုံစွာ သိမ်းဆည်းထားပါသည်။
                                </span>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

    </div>
@endsection

@section('JS-content')
    <script>
        /* ============================================================
                                   SHOW / HIDE PASSWORD
                                ============================================================ */

        document
            .querySelectorAll('.password-toggle')
            .forEach(function(button) {

                button.addEventListener(
                    'click',
                    function() {

                        const targetId =
                            this.dataset.target;

                        const input =
                            document.getElementById(
                                targetId
                            );

                        const icon =
                            this.querySelector('i');


                        if (
                            input.type === 'password'
                        ) {

                            input.type = 'text';

                            icon.classList.remove(
                                'fa-eye'
                            );

                            icon.classList.add(
                                'fa-eye-slash'
                            );

                        } else {

                            input.type = 'password';

                            icon.classList.remove(
                                'fa-eye-slash'
                            );

                            icon.classList.add(
                                'fa-eye'
                            );

                        }

                    }
                );

            });


        /* ============================================================
           PASSWORD STRENGTH
        ============================================================ */

        const newPassword =
            document.getElementById(
                'new_password'
            );

        const strengthBars =
            document.querySelectorAll(
                '.strength-bars span'
            );

        const strengthText =
            document.getElementById(
                'strengthText'
            );


        newPassword?.addEventListener(
            'input',
            function() {

                const password =
                    this.value;


                let score = 0;


                if (
                    password.length >= 8
                ) {

                    score++;

                }


                if (
                    /[A-Z]/.test(password)
                ) {

                    score++;

                }


                if (
                    /[0-9]/.test(password)
                ) {

                    score++;

                }


                if (
                    /[^A-Za-z0-9]/.test(password)
                ) {

                    score++;

                }


                strengthBars.forEach(
                    function(bar, index) {

                        bar.style.background =
                            '#e2e8f0';

                        if (
                            index < score
                        ) {

                            if (score <= 1) {

                                bar.style.background =
                                    '#ef4444';

                            } else if (
                                score === 2
                            ) {

                                bar.style.background =
                                    '#f59e0b';

                            } else if (
                                score === 3
                            ) {

                                bar.style.background =
                                    '#22c55e';

                            } else {

                                bar.style.background =
                                    '#16a34a';

                            }

                        }

                    }
                );


                if (!password) {

                    strengthText.textContent =
                        'စကားဝှက်ခိုင်မာမှု';

                } else if (
                    score <= 1
                ) {

                    strengthText.textContent =
                        'အားနည်း';

                } else if (
                    score === 2
                ) {

                    strengthText.textContent =
                        'အလယ်အလတ်';

                } else if (
                    score === 3
                ) {

                    strengthText.textContent =
                        'ကောင်းမွန်';

                } else {

                    strengthText.textContent =
                        'အလွန်ခိုင်မာ';

                }

            }
        );


        /* ============================================================
           CONFIRM PASSWORD
        ============================================================ */

        const confirmPassword =
            document.getElementById(
                'new_password_confirmation'
            );

        const passwordMatch =
            document.getElementById(
                'passwordMatch'
            );


        function checkPasswordMatch() {

            const password =
                newPassword?.value || '';

            const confirm =
                confirmPassword?.value || '';


            if (!confirm) {

                passwordMatch.textContent =
                    '';

                passwordMatch.className =
                    'password-match';

                return;

            }


            if (
                password === confirm
            ) {

                passwordMatch.innerHTML = `

                <i class="
                    fa-solid
                    fa-circle-check
                "></i>

                စကားဝှက်နှစ်ခု ကိုက်ညီပါသည်။

            `;

                passwordMatch.className =
                    'password-match match';

            } else {

                passwordMatch.innerHTML = `

                <i class="
                    fa-solid
                    fa-circle-xmark
                "></i>

                စကားဝှက်နှစ်ခု မကိုက်ညီပါ။

            `;

                passwordMatch.className =
                    'password-match not-match';

            }

        }


        newPassword?.addEventListener(
            'input',
            checkPasswordMatch
        );


        confirmPassword?.addEventListener(
            'input',
            checkPasswordMatch
        );


        /* ============================================================
           FORM VALIDATION
        ============================================================ */

        document
            .getElementById('changePasswordForm')
            ?.addEventListener(
                'submit',
                function(event) {

                    const password =
                        newPassword.value;

                    const confirm =
                        confirmPassword.value;


                    if (
                        password !== confirm
                    ) {

                        event.preventDefault();

                        passwordMatch.innerHTML = `

                        <i class="
                            fa-solid
                            fa-circle-xmark
                        "></i>

                        စကားဝှက်နှစ်ခု မကိုက်ညီပါ။

                    `;

                        passwordMatch.className =
                            'password-match not-match';


                        confirmPassword.focus();

                        return;

                    }


                    if (
                        password.length < 8
                    ) {

                        event.preventDefault();

                        alert(
                            'စကားဝှက်အသစ်သည် အနည်းဆုံး ၈ လုံးရှိရပါမည်။'
                        );

                        newPassword.focus();

                    }

                }
            );
    </script>
@endsection
