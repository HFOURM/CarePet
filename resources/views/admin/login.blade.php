<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - CarePet</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f6f7f9;
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            color: #111827;
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            padding: 28px;
        }
        .login-title {
            font-size: 20px;
            font-weight: 700;
            margin: 0 0 6px;
        }
        .login-sub {
            font-size: 13px;
            color: #6b7280;
            margin: 0 0 22px;
        }
        .form-group {
            margin-bottom: 16px;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #111827;
        }
        .field-input {
            width: 100%;
            padding: 10px 12px;
            border: 1.5px solid #111827;
            border-radius: 6px;
            font-size: 14px;
            font-family: inherit;
            color: #111827;
            background: #ffffff;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .field-input:focus {
            outline: none;
            border-color: #000000;
            box-shadow: 0 0 0 2px rgba(17, 24, 39, 0.14);
        }
        .field-input.is-error {
            border-color: #dc2626;
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.12);
        }
        .password-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .password-wrap .field-input {
            padding-right: 42px;
        }
        .toggle-pw-btn {
            position: absolute;
            right: 8px;
            background: none;
            border: none;
            padding: 4px;
            cursor: pointer;
            color: #111827;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
        }
        .toggle-pw-btn:hover {
            background: #f3f4f6;
        }
        .field-error {
            display: none;
            margin-top: 6px;
            font-size: 12px;
            color: #dc2626;
            line-height: 1.4;
        }
        .field-error.visible {
            display: block;
        }
        .btn-submit {
            width: 100%;
            padding: 11px 16px;
            border-radius: 6px;
            border: 1px solid #111827;
            background: #111827;
            color: #ffffff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
        }
        .btn-submit:hover {
            background: #000000;
        }
    </style>
</head>
<body>
    @php
        $emailServerError = $errors->first('email');
        $passwordServerError = $errors->first('password');
    @endphp

    <div class="login-card">
        <h1 class="login-title">CarePet Panel Admin</h1>
        <p class="login-sub">Masuk menggunakan akun resepsionis / admin</p>

        <form id="admin-login-form" method="POST" action="{{ route('admin.login.submit') }}" novalidate>
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    id="email"
                    type="text"
                    inputmode="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="field-input {{ $emailServerError ? 'is-error' : '' }}"
                    autocomplete="email"
                    autofocus
                >
                <div id="email-error" class="field-error {{ $emailServerError ? 'visible' : '' }}">
                    {{ $emailServerError }}
                </div>
            </div>

            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <div class="password-wrap">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="field-input {{ $passwordServerError ? 'is-error' : '' }}"
                        autocomplete="current-password"
                    >
                    <button
                        type="button"
                        class="toggle-pw-btn"
                        id="toggle-password"
                        aria-label="Tampilkan kata sandi"
                        aria-pressed="false"
                        onclick="togglePasswordVisibility()"
                    >
                        {{-- Default password tersembunyi: tampil mata kecoret --}}
                        <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                        {{-- Saat password ditampilkan: tampil mata terbuka --}}
                        <svg id="eye-open" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>
                <div id="password-error" class="field-error {{ $passwordServerError ? 'visible' : '' }}">
                    {{ $passwordServerError }}
                </div>
            </div>

            <button type="submit" class="btn-submit">Masuk</button>
        </form>
    </div>

    <script>
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const emailErrorEl = document.getElementById('email-error');
        const passwordErrorEl = document.getElementById('password-error');
        const loginForm = document.getElementById('admin-login-form');

        let emailTouched = {{ $emailServerError ? 'true' : 'false' }};
        let passwordTouched = {{ $passwordServerError ? 'true' : 'false' }};
        let serverPasswordError = @json($passwordServerError ?? '');

        function togglePasswordVisibility() {
            if (!passwordInput) return;
            const eyeOpen = document.getElementById('eye-open');
            const eyeClosed = document.getElementById('eye-closed');
            const btn = document.getElementById('toggle-password');

            const willShow = passwordInput.type === 'password';
            passwordInput.type = willShow ? 'text' : 'password';

            if (eyeOpen && eyeClosed) {
                eyeClosed.style.display = willShow ? 'none' : 'block';
                eyeOpen.style.display = willShow ? 'block' : 'none';
            }
            if (btn) {
                btn.setAttribute('aria-pressed', willShow ? 'true' : 'false');
                btn.setAttribute('aria-label', willShow ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            }
        }

        function setFieldError(inputEl, errorEl, message) {
            if (!inputEl || !errorEl) return;
            if (message) {
                errorEl.textContent = message;
                errorEl.classList.add('visible');
                inputEl.classList.add('is-error');
            } else {
                errorEl.textContent = '';
                errorEl.classList.remove('visible');
                inputEl.classList.remove('is-error');
            }
        }

        function validateEmail(forceShow = false) {
            if (!emailTouched && !forceShow) return true;
            const val = (emailInput.value || '').trim();
            if (!val) {
                setFieldError(emailInput, emailErrorEl, 'Email wajib diisi.');
                return false;
            }
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(val)) {
                setFieldError(emailInput, emailErrorEl, 'Format email tidak sesuai.');
                return false;
            }
            setFieldError(emailInput, emailErrorEl, '');
            return true;
        }

        function validatePassword(forceShow = false, overrideMessage = '') {
            if (!passwordTouched && !forceShow && !overrideMessage) return true;
            const val = passwordInput.value || '';
            if (!val) {
                setFieldError(passwordInput, passwordErrorEl, 'Kata sandi wajib diisi.');
                return false;
            }
            if (overrideMessage) {
                setFieldError(passwordInput, passwordErrorEl, overrideMessage);
                return false;
            }
            setFieldError(passwordInput, passwordErrorEl, '');
            return true;
        }

        emailInput.addEventListener('input', () => {
            if (emailTouched) validateEmail(true);
        });
        emailInput.addEventListener('blur', () => {
            if ((emailInput.value || '').trim() !== '') {
                emailTouched = true;
                validateEmail(true);
            }
        });

        passwordInput.addEventListener('input', () => {
            serverPasswordError = '';
            if (passwordTouched) validatePassword(true);
        });
        passwordInput.addEventListener('blur', () => {
            if (passwordTouched && (passwordInput.value || '') !== '') {
                validatePassword(true);
            }
        });

        loginForm.addEventListener('submit', (e) => {
            emailTouched = true;
            passwordTouched = true;
            serverPasswordError = '';

            const isEmailValid = validateEmail(true);
            const isPasswordValid = validatePassword(true);

            if (!isEmailValid || !isPasswordValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>