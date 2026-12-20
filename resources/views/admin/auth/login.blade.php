
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Admin Login | Wedding Management</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --gold: #b7791f;
            --gold-dark: #986017;
            --gold-light: #f5e2c5;
            --text: #292524;
            --muted: #78716c;
            --border: #eae5de;
            --white: #ffffff;
            --danger: #dc2626;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 20px;
            overflow-x: hidden;
            position: relative;

            font-family: 'Plus Jakarta Sans', 'Battambang', sans-serif;
            color: var(--text);

            background:
                radial-gradient(circle at 10% 15%, rgba(245, 226, 197, .85), transparent 35%),
                radial-gradient(circle at 90% 85%, rgba(183, 121, 31, .12), transparent 35%),
                linear-gradient(135deg, #faf8f4 0%, #f5eee4 50%, #fbf9f5 100%);
        }

        /* Background decorations */

        .background-shape {
            position: fixed;
            border-radius: 50%;
            pointer-events: none;
            filter: blur(2px);
            z-index: 0;
            animation: float 9s ease-in-out infinite;
        }

        .shape-one {
            width: 260px;
            height: 260px;
            top: -90px;
            right: -70px;
            background: rgba(183, 121, 31, .08);
        }

        .shape-two {
            width: 190px;
            height: 190px;
            bottom: -60px;
            left: -50px;
            background: rgba(194, 139, 60, .10);
            animation-delay: -4s;
        }

        .shape-three {
            width: 90px;
            height: 90px;
            top: 20%;
            left: 12%;
            background: rgba(255, 255, 255, .65);
            animation-delay: -2s;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }

            50% {
                transform: translateY(-22px) rotate(8deg);
            }
        }

        /* Main layout */

        .login-wrapper {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            z-index: 2;

            background: rgba(255, 255, 255, .78);
            border: 1px solid rgba(255, 255, 255, .85);
            border-radius: 28px;
            overflow: hidden;

            box-shadow:
                0 30px 80px rgba(80, 55, 25, .10),
                0 4px 15px rgba(80, 55, 25, .04);

            animation: cardEnter .8s cubic-bezier(.2, .8, .2, 1) both;
        }

        @keyframes cardEnter {
            from {
                opacity: 0;
                transform: translateY(25px) scale(.98);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        /* Left branding panel */

        .brand-panel {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 48px;
            overflow: hidden;
            color: white;

            background:
                linear-gradient(145deg, rgba(70, 45, 17, .92), rgba(135, 88, 28, .92)),
                #986017;
        }

        .brand-panel::before {
            content: "";
            position: absolute;
            width: 380px;
            height: 380px;
            border: 1px solid rgba(255, 255, 255, .13);
            border-radius: 50%;
            right: -180px;
            top: -130px;
        }

        .brand-panel::after {
            content: "";
            position: absolute;
            width: 280px;
            height: 280px;
            border: 1px solid rgba(255, 255, 255, .10);
            border-radius: 50%;
            right: -120px;
            top: -80px;
        }

        .brand-content,
        .brand-bottom {
            position: relative;
            z-index: 2;
        }

        .brand-logo {
            width: 62px;
            height: 62px;
            display: grid;
            place-items: center;
            border-radius: 19px;

            background: rgba(255, 255, 255, .15);
            border: 1px solid rgba(255, 255, 255, .22);

            font-size: 30px;
            backdrop-filter: blur(10px);

            box-shadow: 0 10px 30px rgba(0, 0, 0, .12);
        }

        .brand-title {
            margin-top: 35px;
            font-size: 34px;
            line-height: 1.25;
            font-weight: 800;
            letter-spacing: -1.5px;
        }

        .brand-description {
            margin-top: 18px;
            max-width: 350px;
            color: rgba(255, 255, 255, .75);
            font-size: 13px;
            line-height: 1.9;
        }

        .brand-line {
            width: 55px;
            height: 4px;
            margin-top: 28px;
            border-radius: 10px;
            background: #e9bd78;
        }

        .brand-bottom {
            color: rgba(255, 255, 255, .65);
            font-size: 11px;
            line-height: 1.8;
        }

        .brand-bottom strong {
            display: block;
            color: white;
            font-size: 12px;
            margin-bottom: 4px;
        }

        /* Right login panel */

        .login-panel {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 55px 58px;
            background: rgba(255, 255, 255, .92);
        }

        .login-content {
            width: 100%;
            max-width: 360px;
        }

        .mobile-logo {
            display: none;
        }

        .login-heading {
            margin-bottom: 34px;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 15px;
            color: var(--gold);
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.8px;
        }

        .status-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, .10);
        }

        h1 {
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -1.2px;
        }

        .login-subtitle {
            margin-top: 9px;
            color: var(--muted);
            font-size: 12px;
            line-height: 1.8;
        }

        /* Form */

        .form-group {
            margin-bottom: 22px;
        }

        .form-label {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 9px;

            color: #44403c;
            font-size: 11px;
            font-weight: 700;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            width: 19px;
            height: 19px;
            color: #a8a29e;
            pointer-events: none;
            transition: color .2s ease;
        }

        .form-input {
            width: 100%;
            height: 52px;
            padding: 0 48px;
            border: 1px solid var(--border);
            border-radius: 12px;
            outline: none;

            background: #fdfcfb;
            color: var(--text);

            font-family: inherit;
            font-size: 12px;

            transition:
                border-color .25s ease,
                box-shadow .25s ease,
                background .25s ease;
        }

        .form-input::placeholder {
            color: #b8b1a9;
        }

        .form-input:hover {
            border-color: #d6c3a6;
        }

        .form-input:focus {
            border-color: var(--gold);
            background: white;
            box-shadow: 0 0 0 4px rgba(183, 121, 31, .10);
        }

        .input-wrapper:focus-within .input-icon {
            color: var(--gold);
        }

        .password-toggle {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);

            width: 30px;
            height: 30px;
            display: grid;
            place-items: center;

            border: none;
            background: transparent;
            color: #a8a29e;
            cursor: pointer;

            transition: color .2s ease;
        }

        .password-toggle:hover {
            color: var(--gold);
        }

        .password-toggle svg {
            width: 18px;
            height: 18px;
        }

        /* Remember me */

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 4px 0 25px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;

            color: #57534e;
            font-size: 11px;
            cursor: pointer;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: var(--gold);
            cursor: pointer;
        }

        /* Login button */

        .login-button {
            width: 100%;
            height: 53px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;

            border: none;
            border-radius: 12px;

            background: linear-gradient(135deg, #c18a3c, #a36a1d);
            color: white;

            font-family: inherit;
            font-size: 12px;
            font-weight: 800;

            cursor: pointer;
            position: relative;
            overflow: hidden;

            box-shadow: 0 8px 18px rgba(183, 121, 31, .20);

            transition:
                transform .25s ease,
                box-shadow .25s ease,
                filter .25s ease;
        }

        .login-button::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 60%;
            height: 100%;
            background: linear-gradient(
                90deg,
                transparent,
                rgba(255, 255, 255, .20),
                transparent
            );
            transform: skewX(-20deg);
            transition: left .6s ease;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(183, 121, 31, .27);
            filter: brightness(1.05);
        }

        .login-button:hover::before {
            left: 150%;
        }

        .login-button:active {
            transform: scale(.98);
        }

        .login-button svg {
            width: 17px;
            height: 17px;
        }

        /* Errors */

        .alert-error {
            padding: 13px 15px;
            margin-bottom: 22px;

            border: 1px solid #fecaca;
            border-radius: 11px;

            background: #fef2f2;
            color: #b91c1c;

            font-size: 11px;
            line-height: 1.7;

            animation: shake .35s ease;
        }

        .field-error {
            margin-top: 7px;
            color: var(--danger);
            font-size: 10px;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-4px); }
            75% { transform: translateX(4px); }
        }

        /* Footer */

        .login-footer {
            margin-top: 32px;
            padding-top: 20px;
            border-top: 1px solid #f0ece7;

            text-align: center;
            color: #a8a29e;
            font-size: 10px;
            line-height: 1.8;
        }

        .login-footer strong {
            color: #78716c;
            font-weight: 700;
        }

        /* Responsive */

        @media (max-width: 850px) {
            .login-wrapper {
                max-width: 480px;
                min-height: auto;
                grid-template-columns: 1fr;
            }

            .brand-panel {
                display: none;
            }

            .login-panel {
                padding: 45px 40px;
            }

            .mobile-logo {
                display: grid;
                place-items: center;
                width: 58px;
                height: 58px;
                margin-bottom: 25px;

                border-radius: 18px;
                background: var(--gold-light);
                font-size: 27px;
            }
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .login-wrapper {
                border-radius: 22px;
            }

            .login-panel {
                padding: 35px 24px;
            }

            h1 {
                font-size: 25px;
            }

            .login-heading {
                margin-bottom: 28px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: .01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>

<body>

    <div class="background-shape shape-one"></div>
    <div class="background-shape shape-two"></div>
    <div class="background-shape shape-three"></div>

    <main class="login-wrapper">

        <!-- BRANDING PANEL -->
        <section class="brand-panel">

            <div class="brand-content">

                <div class="brand-logo">💍</div>

                <h2 class="brand-title">
                    Wedding<br>
                    Management
                </h2>

                <p class="brand-description">
                    Your complete wedding management workspace.
                    Manage guests, invitations, events, check-in
                    and financial records in one place.
                    <br><br>
                    ប្រព័ន្ធគ្រប់គ្រងកម្មវិធីអាពាហ៍ពិពាហ៍
                    ប្រកបដោយភាពងាយស្រួល និងទំនើប។
                </p>

                <div class="brand-line"></div>

            </div>

            <div class="brand-bottom">
                <strong>Wedding Admin System</strong>
                A beautiful beginning, managed with care.
            </div>

        </section>


        <!-- LOGIN PANEL -->
        <section class="login-panel">

            <div class="login-content">

                <div class="mobile-logo">💍</div>

                <div class="login-heading">

                    <div class="eyebrow">
                        <span class="status-dot"></span>
                        ADMINISTRATOR ACCESS
                    </div>

                    <h1>Welcome back</h1>

                    <p class="login-subtitle">
                        សូមស្វាគមន៍មកកាន់ប្រព័ន្ធគ្រប់គ្រង។
                        <br>
                        Sign in to continue to your dashboard.
                    </p>

                </div>


                <!-- GENERAL ERROR -->
                @if(session('error'))
                    <div class="alert-error">
                        {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-error">
                        <strong>Login unsuccessful.</strong>
                        Please check your email and password.
                    </div>
                @endif


                <!-- LOGIN FORM -->
                <form method="POST"
                      action="{{ route('admin.login.submit') }}">

                    @csrf

                    <!-- EMAIL -->
                    <div class="form-group">

                        <label class="form-label" for="email">
                            Email Address
                            <span>អ៊ីមែល</span>
                        </label>

                        <div class="input-wrapper">

                            <svg class="input-icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <rect x="3" y="5" width="18" height="14" rx="3"/>
                                <path d="m4 7 8 6 8-6"/>

                            </svg>

                            <input
                                class="form-input"
                                type="email"
                                id="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="admin@example.com"
                                autocomplete="username"
                                required
                                autofocus
                            >

                        </div>

                        @error('email')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- PASSWORD -->
                    <div class="form-group">

                        <label class="form-label" for="password">
                            Password
                            <span>ពាក្យសម្ងាត់</span>
                        </label>

                        <div class="input-wrapper">

                            <svg class="input-icon"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.7">

                                <rect x="4" y="10" width="16" height="11" rx="2"/>
                                <path d="M8 10V7a4 4 0 0 1 8 0v3"/>

                            </svg>

                            <input
                                class="form-input"
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="password-toggle"
                                id="togglePassword"
                                aria-label="Show password"
                            >

                                <svg id="eyeIcon"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.7">

                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                                    <circle cx="12" cy="12" r="3"/>

                                </svg>

                            </button>

                        </div>

                        @error('password')
                            <p class="field-error">{{ $message }}</p>
                        @enderror

                    </div>


                    <!-- REMEMBER ME -->
                    <div class="form-options">

                        <label class="remember">

                            <input
                                type="checkbox"
                                name="remember"
                                value="1"
                                {{ old('remember') ? 'checked' : '' }}
                            >

                            Remember me

                        </label>

                    </div>


                    <!-- SUBMIT -->
                    <button type="submit" class="login-button">

                        <span>Sign In to Dashboard</span>

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="2">

                            <path d="M5 12h14"/>
                            <path d="m13 6 6 6-6 6"/>

                        </svg>

                    </button>

                </form>


                <div class="login-footer">
                    © {{ date('Y') }}
                    <strong>Wedding Management System</strong>
                    <br>
                    Secure Administrator Access
                </div>

            </div>

        </section>

    </main>


    <!-- PASSWORD VISIBILITY -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');

            toggleButton.addEventListener('click', function () {

                const isPassword =
                    passwordInput.type === 'password';

                passwordInput.type = isPassword
                    ? 'text'
                    : 'password';

                toggleButton.setAttribute(
                    'aria-label',
                    isPassword ? 'Hide password' : 'Show password'
                );

                eyeIcon.innerHTML = isPassword
                    ? `
                        <path d="M3 3l18 18"/>
                        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
                        <path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.5 0 10 7 10 7a15 15 0 0 1-3.1 3.8"/>
                        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.5 7 10 7c1.5 0 2.8-.4 4-1"/>
                      `
                    : `
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/>
                        <circle cx="12" cy="12" r="3"/>
                      `;

            });

        });
    </script>

</body>
</html>
