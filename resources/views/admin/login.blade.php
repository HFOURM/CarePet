<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - CarePet</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --ink-black: #0D1B2A;
            --prussian-blue: #1B263B;
            --dusk-blue: #415A77;
            --dusty-denim: #778DA9;
            --alabaster-grey: #E0E1DD;
            --pure-white: #FFFFFF;
            --border-color: #CBD5E1;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: 'Inter', 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--alabaster-grey);
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            color: var(--ink-black);
            -webkit-font-smoothing: antialiased;
        }
        .login-wrap {
            width: 100%;
            max-width: 440px;
        }
        .login-brand-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 14px;
            padding: 0 4px;
        }
        .login-brand {
            font-size: 20px;
            font-weight: 700;
            color: var(--ink-black);
            letter-spacing: -0.02em;
        }
        .login-brand-badge {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--pure-white);
            background-color: var(--ink-black);
            padding: 4px 10px;
            border-radius: 999px;
        }
        .login-card {
            width: 100%;
            background: var(--pure-white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 30px 28px;
            box-shadow: 0 10px 30px rgba(13, 27, 42, 0.08);
        }
        .login-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--ink-black);
            margin: 0 0 6px;
            letter-spacing: -0.02em;
        }
        .login-sub {
            font-size: 13px;
            color: var(--dusty-denim);
            margin: 0 0 24px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--ink-black);
        }
        .field-input {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: var(--ink-black);
            background: var(--pure-white);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .field-input:focus {
            outline: none;
            border-color: var(--dusk-blue);
            box-shadow: 0 0 0 3px rgba(65, 90, 119, 0.16);
        }
        .field-input.is-error {
            border-color: #DC2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.12);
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
            padding: 5px;
            cursor: pointer;
            color: var(--dusk-blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
        }
        .toggle-pw-btn:hover {
            background: #F1F5F9;
            color: var(--ink-black);
        }
        .field-error {
            display: none;
            margin-top: 6px;
            font-size: 12px;
            color: #991B1B;
            line-height: 1.4;
        }
        .field-error.visible {
            display: block;
        }
        .btn-submit {
            width: 100%;
            padding: 11px 16px;
            border-radius: 8px;
            border: 1px solid var(--ink-black);
            background: var(--ink-black);
            color: var(--pure-white);
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            margin-top: 6px;
            transition: background-color 0.15s ease, border-color 0.15s ease;
        }
        .btn-submit:hover {
            background: var(--prussian-blue);
            border-color: var(--prussian-blue);
        }
        .login-footer-note {
            margin-top: 16px;
            padding: 10px 12px;
            border-radius: 8px;
            background-color: var(--alabaster-grey);
            color: var(--prussian-blue);
            font-size: 12px;
            text-align: center;
        }
        @media (max-width: 480px) {
            body {
                padding: 16px;
            }
            .login-card {
                padding: 24px 20px;
            }
            .login-title {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    @php
        $emailServerError = $errors->first('email');
        $passwordServerError = $errors->first('password');
    @endphp

    <div class="login-wrap">
        <div class="login-brand-bar">
            <div class="login-brand">CarePet</div>
            <span class="login-brand-badge">PANEL ADMIN</span>
        </div>

        <div class="login-card">
            <h1 class="login-title">Masuk ke Panel Admin</h1>
            <p class="login-sub">Gunakan akun resepsionis atau admin operasional CarePet</p>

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
                        placeholder="admin@carepet.local"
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
                            placeholder="Masukkan kata sandi"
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
                            <svg id="eye-closed" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"></path>
                                <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>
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

            <div class="login-footer-note">
                Akses dibatasi khusus untuk staf dengan peran admin.
            </div>
        </div>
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
