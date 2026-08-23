@extends('buyer.layout.main')

@section('content')
    <div class="container">
        <div class="page-header">
            <h3 class="page-title"> စကားဝှက် ပြောင်းလဲရန် </h3>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('buyer#dashboard') }}"
                            class=" text-decoration-none">ပင်မစာမျက်နှာ</a></li>
                    <li class="breadcrumb-item active" aria-current="page">စကားဝှက် ပြောင်းလဲရန်</li>
                </ol>
            </nav>
        </div>
        <hr>




        <div class="password-page">

            <div class="password-card">

                {{-- ========================================================
             HEADER
        ========================================================= --}}

                <div class="password-header">

                    <div class="password-header-content">

                        <div class="security-icon">

                            <i class="fa-solid fa-shield-halved"></i>

                        </div>

                        <h4>
                            စကားဝှက် ပြောင်းလဲရန်
                        </h4>

                        <p>
                            သင့်ကုမ္ပဏီအကောင့်၏ လုံခြုံရေးအတွက်
                            စကားဝှက်အသစ်တစ်ခု သတ်မှတ်ပါ။
                        </p>

                    </div>

                </div>


                {{-- ========================================================
             FORM
        ========================================================= --}}

                <div class="password-body">

                    <form action="{{ route('BuyerProfile#passwordChange') }}" method="POST" id="changePasswordForm">

                        @csrf


                        {{-- ==================================================
                     OLD PASSWORD
                ================================================== --}}

                        <div class="password-field">

                            <label class="password-label">

                                လက်ရှိစကားဝှက်

                            </label>

                            <div class="password-input-wrapper">

                                <i
                                    class="
                            fa-solid
                            fa-lock
                            password-input-icon
                        "></i>


                                <input type="password" name="old_password" id="old_password"
                                    class="password-input @error('old_password') is-invalid @enderror"
                                    placeholder="လက်ရှိစကားဝှက်ထည့်ရန်" autocomplete="current-password">


                                <button type="button" class="password-toggle" data-target="old_password"
                                    aria-label="စကားဝှက်ကြည့်ရန်">

                                    <i class="fa-solid fa-eye"></i>

                                </button>

                            </div>


                            @error('old_password')
                                <div class="invalid-feedback d-block">

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>


                        {{-- ==================================================
                     NEW PASSWORD
                ================================================== --}}

                        <div class="password-field">

                            <label class="password-label">

                                စကားဝှက်အသစ်

                            </label>

                            <div class="password-input-wrapper">

                                <i
                                    class="
                            fa-solid
                            fa-key
                            password-input-icon
                        "></i>


                                <input type="password" name="new_password" id="new_password"
                                    class="password-input @error('new_password') is-invalid @enderror"
                                    placeholder="စကားဝှက်အသစ်ထည့်ရန်" autocomplete="new-password">


                                <button type="button" class="password-toggle" data-target="new_password"
                                    aria-label="စကားဝှက်ကြည့်ရန်">

                                    <i class="fa-solid fa-eye"></i>

                                </button>

                            </div>


                            {{-- PASSWORD STRENGTH --}}

                            <div class="strength-wrapper">

                                <div class="strength-bars">

                                    <span></span>
                                    <span></span>
                                    <span></span>
                                    <span></span>

                                </div>


                                <div id="strengthText" class="strength-text">
                                    စကားဝှက်ခိုင်မာမှု
                                </div>

                            </div>


                            @error('new_password')
                                <div class="text-danger mt-2" style="font-size:12px;">

                                    {{ $message }}

                                </div>
                            @enderror

                        </div>


                        {{-- ==================================================
                     CONFIRM PASSWORD
                ================================================== --}}

                        <div class="password-field">

                            <label class="password-label">

                                စကားဝှက်အသစ် ထပ်မံအတည်ပြုရန်

                            </label>

                            <div class="password-input-wrapper">

                                <i
                                    class="
                            fa-solid
                            fa-shield-check
                            password-input-icon
                        "></i>


                                <input type="password" name="new_password_confirmation" id="new_password_confirmation"
                                    class="password-input" placeholder="စကားဝှက်အသစ်ကို ထပ်မံထည့်ရန်"
                                    autocomplete="new-password">


                                <button type="button" class="password-toggle" data-target="new_password_confirmation"
                                    aria-label="စကားဝှက်ကြည့်ရန်">

                                    <i class="fa-solid fa-eye"></i>

                                </button>

                            </div>


                            <div id="passwordMatch" class="password-match"></div>

                        </div>


                        {{-- ==================================================
                     SECURITY NOTE
                ================================================== --}}

                        <div class="security-note">

                            <i class="fa-solid fa-circle-info"></i>

                            <div>

                                <strong>လုံခြုံရေးအကြံပြုချက်</strong><br>

                                စကားဝှက်တွင် အနည်းဆုံး
                                <strong>၈ လုံး</strong> ပါဝင်ပြီး
                                စာလုံးအကြီး၊ နံပါတ်နှင့်
                                အထူးသင်္ကေတများ ထည့်သွင်းအသုံးပြုပါ။

                            </div>

                        </div>


                        {{-- ==================================================
                     SUBMIT BUTTON
                ================================================== --}}

                        <button type="submit" class="change-password-btn">

                            <i class="fa-solid fa-lock-open"></i>

                            စကားဝှက် ပြောင်းလဲမည်

                        </button>

                    </form>

                </div>

            </div>

        </div>
    </div>
@endsection


@section('JS-content')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            /* ============================================================
               SHOW / HIDE PASSWORD
            ============================================================ */

            document
                .querySelectorAll('.password-toggle')
                .forEach(function(button) {

                    button.addEventListener('click', function() {

                        const targetId =
                            this.dataset.target;

                        const input =
                            document.getElementById(targetId);

                        const icon =
                            this.querySelector('i');

                        if (!input || !icon) return;


                        if (input.type === 'password') {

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

                    });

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


                    // အနည်းဆုံး ၈ လုံး
                    if (password.length >= 8) {

                        score++;

                    }


                    // စာလုံးအကြီး
                    if (/[A-Z]/.test(password)) {

                        score++;

                    }


                    // နံပါတ်
                    if (/[0-9]/.test(password)) {

                        score++;

                    }


                    // Special Character
                    if (/[^A-Za-z0-9]/.test(password)) {

                        score++;

                    }


                    strengthBars.forEach(
                        function(bar, index) {

                            bar.style.background =
                                '#e2e8f0';

                            bar.classList.remove(
                                'active'
                            );


                            if (index < score) {

                                bar.classList.add(
                                    'active'
                                );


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

                    } else if (score <= 1) {

                        strengthText.textContent =
                            'အားနည်း';

                    } else if (score === 2) {

                        strengthText.textContent =
                            'အလယ်အလတ်';

                    } else if (score === 3) {

                        strengthText.textContent =
                            'ကောင်းမွန်';

                    } else {

                        strengthText.textContent =
                            'အလွန်ခိုင်မာ';

                    }


                    checkPasswordMatch();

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

                if (!confirmPassword || !passwordMatch) {
                    return;
                }


                const password =
                    newPassword?.value || '';

                const confirm =
                    confirmPassword.value || '';


                if (!confirm) {

                    passwordMatch.textContent = '';

                    passwordMatch.className =
                        'password-match';

                    return;

                }


                if (password === confirm) {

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

                        const oldPassword =
                            document.getElementById(
                                'old_password'
                            )?.value.trim();

                        const password =
                            newPassword?.value || '';

                        const confirm =
                            confirmPassword?.value || '';


                        /* ----------------------------------------------
                           OLD PASSWORD REQUIRED
                        ---------------------------------------------- */

                        if (!oldPassword) {

                            event.preventDefault();

                            alert(
                                'ကျေးဇူးပြု၍ လက်ရှိစကားဝှက်ကို ထည့်သွင်းပေးပါ။'
                            );

                            document
                                .getElementById(
                                    'old_password'
                                )
                                .focus();

                            return;

                        }


                        /* ----------------------------------------------
                           NEW PASSWORD REQUIRED
                        ---------------------------------------------- */

                        if (!password) {

                            event.preventDefault();

                            alert(
                                'ကျေးဇူးပြု၍ စကားဝှက်အသစ်ကို ထည့်သွင်းပေးပါ။'
                            );

                            newPassword.focus();

                            return;

                        }


                        /* ----------------------------------------------
                           MINIMUM 8 CHARACTERS
                        ---------------------------------------------- */

                        if (password.length < 8) {

                            event.preventDefault();

                            alert(
                                'စကားဝှက်အသစ်သည် အနည်းဆုံး ၈ လုံးရှိရပါမည်။'
                            );

                            newPassword.focus();

                            return;

                        }


                        /* ----------------------------------------------
                           PASSWORD MATCH
                        ---------------------------------------------- */

                        if (password !== confirm) {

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

                    }
                );

        });
    </script>
@endsection
