<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ env('APP_NAME', 'Deccan Staycations') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome-free/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/adminlte.min2167.css?v=3.2.0') }}">
    <style>
        :root {
            --login-bg: #edf8e6;
            --login-surface: rgba(255, 255, 255, 0.78);
            --login-card: #ffffff;
            --login-primary: #1c7df0;
            --login-primary-dark: #125dbe;
            --login-text: #18243d;
            --login-muted: #7484a3;
            --login-border: #d9e4f7;
            --login-shadow: 0 28px 65px rgba(39, 61, 102, 0.18);
        }

        * {
            box-sizing: border-box;
        }

        body.login-screen {
            min-height: 100vh;
            margin: 0;
            font-family: "Plus Jakarta Sans", sans-serif;
            background:
                radial-gradient(circle at top left, rgba(28, 125, 240, 0.12), transparent 28%),
                radial-gradient(circle at bottom right, rgba(114, 191, 110, 0.16), transparent 26%),
                linear-gradient(180deg, #f4fbef 0%, var(--login-bg) 100%);
            color: var(--login-text);
        }

        .login-stage {
            min-height: 100vh;
            padding: 42px 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: visible;
        }

        .login-stage::before,
        .login-stage::after {
            content: "";
            position: absolute;
            border-radius: 999px;
            filter: blur(8px);
            pointer-events: none;
        }

        .login-stage::before {
            width: 280px;
            height: 280px;
            top: -80px;
            left: -70px;
            background: rgba(28, 125, 240, 0.12);
        }

        .login-stage::after {
            width: 320px;
            height: 320px;
            right: -110px;
            bottom: 0px;
            background: rgba(102, 187, 106, 0.14);
        }

        .login-shell {
            position: relative;
            z-index: 1;
            width: min(1220px, 100%);
            border-radius: 38px;
            overflow: hidden;
            background: var(--login-surface);
            box-shadow: var(--login-shadow);
            backdrop-filter: blur(18px);
        }

        .login-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            min-height: 760px;
        }

        .login-showcase {
            position: relative;
            padding: 28px;
            background:
                linear-gradient(180deg, rgba(18, 39, 79, 0.1) 0%, rgba(18, 39, 79, 0.5) 100%),
                url("{{ asset('assets/images/wes-fischer-g39p1kDjvSY-unsplash.jpg') }}") center center / cover no-repeat;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 100%;
        }

        .login-showcase::after {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(6, 18, 38, 0.08) 0%, rgba(6, 18, 38, 0.6) 100%);
        }

        .login-showcase > * {
            position: relative;
            z-index: 1;
        }

        .login-brand-pill {
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-top: 14px;
            margin-left: 14px;
            padding: 12px 18px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            backdrop-filter: blur(10px);
            box-shadow: 0 14px 32px rgba(8, 16, 30, 0.2);
        }

        .login-brand-pill__icon {
            width: 34px;
            height: 34px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.16);
            font-size: 0.95rem;
        }

        .login-brand-pill__text strong {
            display: block;
            font-size: 0.98rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .login-brand-pill__text span {
            display: block;
            margin-top: 2px;
            font-size: 0.78rem;
            opacity: 0.82;
        }

        .login-showcase__content {
            max-width: 420px;
            color: #fff;
        }

        .login-showcase__content h1 {
            margin: 0 0 14px;
            font-size: clamp(2.4rem, 4vw, 3.7rem);
            line-height: 1.02;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .login-showcase__content p {
            margin: 0 0 24px;
            font-size: 1rem;
            line-height: 1.75;
            color: rgba(255, 255, 255, 0.85);
        }

        .login-showcase__tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .login-showcase__tag {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            font-size: 0.87rem;
            font-weight: 600;
            backdrop-filter: blur(8px);
        }

        .login-form-panel {
            background: var(--login-card);
            padding: 34px 54px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-panel__top {
            display: flex;
            justify-content: flex-end;
            margin-top: 10px;
            margin-right: 10px;
            margin-bottom: 22px;
        }

        .login-panel__chip {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 10px 16px;
            border-radius: 999px;
            background: #0f1724;
            color: #fff;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .login-form-wrap {
            width: min(100%, 470px);
            margin: 0 auto;
        }

        .login-logo {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
            color: var(--login-text);
            text-decoration: none !important;
        }

        .login-logo__mark {
            width: 46px;
            height: 46px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--login-primary) 0%, #4ba2ff 100%);
            color: #fff;
            font-size: 1.15rem;
            box-shadow: 0 18px 30px rgba(28, 125, 240, 0.22);
        }

        .login-logo__text strong {
            display: block;
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: 0.02em;
        }

        .login-logo__text span {
            display: block;
            margin-top: 2px;
            color: var(--login-muted);
            font-size: 0.82rem;
            font-weight: 600;
        }

        .login-heading h2 {
            margin: 0;
            color: #1f2d4b;
            font-size: clamp(2rem, 3vw, 2.7rem);
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -0.04em;
        }

        .login-heading p {
            margin: 12px 0 0;
            color: var(--login-muted);
            font-size: 0.98rem;
            line-height: 1.7;
        }

        .login-alert {
            margin-top: 24px;
            margin-bottom: 0;
            padding: 14px 16px;
            border: 0;
            border-radius: 18px;
            font-size: 0.93rem;
            box-shadow: 0 14px 24px rgba(31, 45, 75, 0.08);
        }

        .login-alert ul {
            margin: 0;
            padding-left: 18px;
        }

        .login-form {
            margin-top: 28px;
        }

        .login-field {
            margin-bottom: 20px;
        }

        .login-label {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 10px;
            color: #425371;
            font-size: 0.86rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }

        .login-label i {
            color: var(--login-primary);
            font-size: 0.92rem;
        }

        .login-input-wrap {
            position: relative;
        }

        .login-input {
            height: 62px;
            border: 1px solid var(--login-border);
            border-radius: 20px;
            padding: 18px 20px;
            font-size: 1rem;
            font-weight: 600;
            color: var(--login-text);
            box-shadow: none !important;
            transition: border-color 0.25s ease, box-shadow 0.25s ease, transform 0.25s ease;
        }

        .login-input--password {
            padding-right: 60px;
        }

        .login-input:focus {
            border-color: var(--login-primary);
            box-shadow: 0 0 0 4px rgba(28, 125, 240, 0.11) !important;
            transform: translateY(-1px);
        }

        .login-password-toggle {
            position: absolute;
            top: 50%;
            right: 16px;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            border: 0;
            border-radius: 12px;
            background: #eef4ff;
            color: #59739e;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .login-password-toggle:hover,
        .login-password-toggle:focus {
            background: #dfeafe;
            color: var(--login-primary);
            outline: none;
        }

        .login-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 4px;
            margin-bottom: 28px;
        }

        .login-remember {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #26344f;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 0;
        }

        .login-remember input {
            width: 18px;
            height: 18px;
            accent-color: var(--login-primary);
        }

        .login-row__hint {
            color: var(--login-muted);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .login-submit {
            height: 58px;
            border: 0;
            border-radius: 18px;
            background: linear-gradient(135deg, var(--login-primary) 0%, #278cf9 100%);
            color: #fff;
            font-size: 1.08rem;
            font-weight: 700;
            letter-spacing: 0.01em;
            box-shadow: 0 18px 30px rgba(28, 125, 240, 0.26);
            transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
        }

        .login-submit:hover,
        .login-submit:focus {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 22px 34px rgba(28, 125, 240, 0.32);
        }

        .login-submit:disabled,
        .login-submit.is-loading {
            opacity: 0.88;
            cursor: not-allowed;
            transform: none;
        }

        .login-footer-note {
            margin-top: 20px;
            text-align: center;
            color: var(--login-muted);
            font-size: 0.9rem;
            font-weight: 600;
        }

        .login-footer-note strong {
            color: #33456b;
        }
        .login-page, .register-page{
            height:auto;
            overflow-x:hidden;
        }

        @media (max-width: 991.98px) {
            .login-stage {
                padding: 24px 14px;
            }

            .login-grid {
                grid-template-columns: 1fr;
            }

            .login-showcase {
                min-height: 420px;
            }

            .login-form-panel {
                padding: 30px 26px;
            }

            .login-form-wrap {
                width: 100%;
            }
        }

        @media (max-width: 575.98px) {
            .login-shell {
                border-radius: 26px;
            }

            .login-showcase {
                min-height: 340px;
                padding: 22px;
            }

            .login-showcase__content h1 {
                font-size: 2.1rem;
            }

            .login-form-panel {
                padding: 24px 18px;
            }

            .login-panel__top {
                justify-content: flex-start;
                margin-top: 6px;
                margin-right: 0;
                margin-bottom: 16px;
            }

            .login-row {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>
</head>

<body class="hold-transition login-page login-screen">
    <main class="login-stage">
        <div class="login-shell">
            <div class="login-grid">
                <section class="login-showcase">
                    <div class="login-brand-pill">
                        <span class="login-brand-pill__icon">
                            <i class="fas fa-compass"></i>
                        </span>
                        <span class="login-brand-pill__text">
                            <strong>{{ env('APP_NAME', 'Deccan Staycations') }}</strong>
                            <span>Administration Portal</span>
                        </span>
                    </div>

                    <div class="login-showcase__content">
                        <h1>Manage operations with clarity and confidence.</h1>
                        <p>Access the admin dashboard to oversee accounts, property workflows, and platform activity from one secure place.</p>
                        <div class="login-showcase__tags">
                            <span class="login-showcase__tag">
                                <i class="fas fa-shield-halved"></i>
                                Secure access
                            </span>
                            <span class="login-showcase__tag">
                                <i class="fas fa-layer-group"></i>
                                Centralized control
                            </span>
                        </div>
                    </div>
                </section>

                <section class="login-form-panel">
                    <div class="login-panel__top">
                        <span class="login-panel__chip">
                            <i class="fas fa-right-to-bracket"></i>
                            Administrator Login
                        </span>
                    </div>

                    <div class="login-form-wrap">
                        <a href="{{ route('admin.login') }}" class="login-logo">
                            <span class="login-logo__mark">
                                <i class="fas fa-building"></i>
                            </span>
                            <span class="login-logo__text">
                                <strong>{{ env('APP_NAME', 'Deccan Staycations') }}</strong>
                                <span>Welcome back</span>
                            </span>
                        </a>

                        <div class="login-heading">
                            <h2>Sign in to your workspace</h2>
                            <p>Enter your admin credentials below to continue to the dashboard.</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger login-alert">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if(Session::has('error_message'))
                            <div class="alert alert-danger alert-dismissible fade show login-alert" role="alert">
                                <strong>Error:</strong> {{ Session::get('error_message') }}
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif

                        <form action="{{ route('admin.login') }}" method="post" id="loginForm" class="login-form">
                            @csrf

                            <div class="login-field">
                                <label class="login-label" for="email">
                                    <i class="fas fa-envelope"></i>
                                    Email Address
                                </label>
                                <div class="login-input-wrap">
                                    <input
                                        type="email"
                                        id="email"
                                        class="form-control login-input"
                                        name="email"
                                        autocomplete="email"
                                        required
                                        value="@if(isset($_COOKIE['email'])){{ $_COOKIE['email'] }}@endif"
                                        placeholder="Enter your email">
                                </div>
                            </div>

                            <div class="login-field">
                                <label class="login-label" for="password">
                                    <i class="fas fa-lock"></i>
                                    Password
                                </label>
                                <div class="login-input-wrap">
                                    <input
                                        type="password"
                                        id="password"
                                        name="password"
                                        autocomplete="current-password"
                                        required
                                        class="form-control login-input login-input--password"
                                        value="@if(isset($_COOKIE['password'])){{ $_COOKIE['password'] }}@endif"
                                        placeholder="Enter your password">
                                    <button type="button" class="login-password-toggle" id="togglePassword" aria-label="Show password">
                                        <i class="far fa-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="login-row">
                                <label class="login-remember" for="remember">
                                    <input type="checkbox" id="remember" name="remember" @if(isset($_COOKIE['email'])) checked @endif>
                                    <span>Remember Me</span>
                                </label>
                                <span class="login-row__hint">Secure access for authorized administrators only</span>
                            </div>

                            <button type="submit" class="btn btn-block login-submit">
                                Sign In
                            </button>

                            <p class="login-footer-note">
                                Protected portal for <strong>{{ env('APP_NAME', 'Deccan Staycations') }}</strong> management.
                            </p>
                        </form>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        $(document).ready(function () {
            $('.alert-dismissible').delay(3500).fadeOut(400);

            $('#togglePassword').on('click', function () {
                const passwordInput = $('#password');
                const icon = $(this).find('i');
                const isPassword = passwordInput.attr('type') === 'password';

                passwordInput.attr('type', isPassword ? 'text' : 'password');
                icon.toggleClass('fa-eye', !isPassword);
                icon.toggleClass('fa-eye-slash', isPassword);
            });

            $('#loginForm').on('submit', function () {
                const submitButton = $(this).find('button[type="submit"]');
                submitButton.prop('disabled', true).addClass('is-loading');
            });
        });
    </script>
</body>

</html>
