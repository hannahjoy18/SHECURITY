
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - Shecurity</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

    <style>
        /* Security alert popup */
        .security-popup-overlay {
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(15, 23, 42, 0.62);
            backdrop-filter: blur(7px);
            -webkit-backdrop-filter: blur(7px);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }

        .security-popup-overlay.is-visible {
            opacity: 1;
            visibility: visible;
        }

        .security-popup {
            position: relative;
            width: 100%;
            max-width: 430px;
            padding: 34px 30px 26px;
            overflow: hidden;
            border: 1px solid #e8efff;
            border-radius: 24px;
            background: #ffffff;
            box-shadow: 0 28px 80px rgba(15, 23, 42, 0.3);
            text-align: center;
            transform: translateY(25px) scale(0.96);
            transition: transform 0.35s ease;
        }

        .security-popup-overlay.is-visible .security-popup {
            transform: translateY(0) scale(1);
        }

        .security-popup-accent {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #2563eb, #38bdf8, #6366f1);
        }

        .security-popup-close {
            position: absolute;
            top: 15px;
            right: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 35px;
            height: 35px;
            border: none;
            border-radius: 50%;
            background: #f1f5f9;
            color: #475569;
            font-size: 23px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }

        .security-popup-close:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        .security-popup-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 82px;
            height: 82px;
            margin: 8px auto 19px;
            border: 8px solid #eff6ff;
            border-radius: 26px;
            background: linear-gradient(145deg, #2563eb, #38bdf8);
            color: #ffffff;
            box-shadow: 0 10px 25px rgba(37, 99, 235, 0.22);
        }

        .security-popup-icon svg {
            width: 39px;
            height: 39px;
        }

        .security-popup-label {
            display: inline-block;
            margin-bottom: 13px;
            padding: 7px 12px;
            border-radius: 30px;
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 1.3px;
        }

        .security-popup h2 {
            margin: 0 0 12px;
            color: #172554;
            font-size: 26px;
            line-height: 1.3;
            letter-spacing: -0.6px;
        }

        .security-popup-description {
            margin: 0 0 24px;
            color: #64748b;
            font-size: 14px;
            line-height: 1.75;
        }

        .security-popup-cta {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            min-height: 49px;
            padding: 13px 18px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(100deg, #2563eb, #1d4ed8);
            box-shadow: 0 7px 18px rgba(37, 99, 235, 0.2);
            color: #ffffff;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .security-popup-cta:hover {
            transform: translateY(-2px);
            box-shadow: 0 11px 24px rgba(37, 99, 235, 0.3);
        }

        .security-popup-cta span {
            font-size: 19px;
            transition: transform 0.2s;
        }

        .security-popup-cta:hover span {
            transform: translateX(4px);
        }

        .security-popup-dismiss {
            margin-top: 13px;
            padding: 9px 15px;
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 13px;
            cursor: pointer;
        }

        .security-popup-dismiss:hover {
            color: #1d4ed8;
        }

        @media (max-width: 480px) {
            .security-popup {
                padding: 30px 22px 22px;
                border-radius: 21px;
            }

            .security-popup h2 {
                font-size: 23px;
            }

            .security-popup-description {
                font-size: 13px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .security-popup-overlay,
            .security-popup {
                transition: none;
            }
        }
    </style>
</head>
<body>
    <main class="auth-wrapper">
        <section class="auth-panel">
            <a href="{{ route('landing') }}" class="auth-brand" aria-label="Shecurity home">
                <span class="logo">S</span>
                <span>Shecurity</span>
            </a>

            <section class="auth-intro">
                <p class="eyebrow">SECURITY AWARENESS</p>
                <h1>Welcome back.</h1>
                <p class="intro-description">
                    Sign in to continue exploring Shecurity, an educational platform
                    designed to help you recognize phishing attempts and stay safer online.
                </p>

                <ul class="intro-points">
                    <li>
                        <span class="point-check" aria-hidden="true">✓</span>
                        Learn to recognize suspicious messages.
                    </li>
                    <li>
                        <span class="point-check" aria-hidden="true">✓</span>
                        Practice identifying common phishing warning signs.
                    </li>
                    <li>
                        <span class="point-check" aria-hidden="true">✓</span>
                        Improve your online security awareness.
                    </li>
                </ul>
            </section>

            <section class="auth-content">
                <div class="form-heading">
                    <h2>Sign in</h2>
                    <p>Enter your account details to continue.</p>
                </div>

                <form
                    class="auth-form"
                    id="login-form"
                    method="POST"
                    action="{{ route('login.store') }}"
                >
                    @csrf

                    @if ($errors->any())
                        <div class="form-message" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="field">
                        <label for="email">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email address"
                            autocomplete="username"
                            value="{{ old('email') }}"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="password">Password</label>
                        <div class="password-wrap">
                            <input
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
                                id="password-toggle"
                                aria-label="Show password"
                            >Show</button>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('register') }}" class="auth-link">
                            Create an account
                        </a>

                        <button type="submit" class="button">Sign in</button>
                    </div>
                </form>
            </section>
        </section>

        <footer class="auth-footer">
            <span>© {{ date('Y') }} Shecurity</span>
            <a href="{{ route('landing') }}">Back to home</a>
        </footer>
    </main>

    <!-- Security awareness popup -->
    <div
        class="security-popup-overlay"
        id="security-popup-overlay"
        role="dialog"
        aria-modal="true"
        aria-labelledby="security-popup-title"
        aria-describedby="security-popup-description"
        aria-hidden="true"
    >
        <section class="security-popup">
            <div class="security-popup-accent"></div>

            <button
                type="button"
                class="security-popup-close"
                id="security-popup-close"
                aria-label="Close security notice"
            >&times;</button>

            <div class="security-popup-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                    <path d="M9 12l2 2 4-4"/>
                </svg>
            </div>

            <span class="security-popup-label">SHECURITY SECURITY NOTICE</span>

            <h2 id="security-popup-title">Protect Your Account</h2>

            <p
                class="security-popup-description"
                id="security-popup-description"
            >
                Security alerts can look convincing. Explore this interactive
                notice to learn how to recognize suspicious messages and stay
                safer online.
            </p>

            <a
                href="{{ route('security-check') }}"
                class="security-popup-cta"
            >
                Review Security Notice <span aria-hidden="true">→</span>
            </a>

            <button
                type="button"
                class="security-popup-dismiss"
                id="security-popup-dismiss"
            >
                Maybe later
            </button>
        </section>
    </div>

    <script>
        // Show or hide the password
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('password-toggle');

        passwordToggle.addEventListener('click', function () {
            const isPasswordHidden = passwordInput.type === 'password';

            passwordInput.type = isPasswordHidden ? 'text' : 'password';
            passwordToggle.textContent = isPasswordHidden ? 'Hide' : 'Show';

            passwordToggle.setAttribute(
                'aria-label',
                isPasswordHidden ? 'Hide password' : 'Show password'
            );
        });

        // Security awareness popup
        const securityPopup = document.getElementById('security-popup-overlay');
        const securityClose = document.getElementById('security-popup-close');
        const securityDismiss = document.getElementById('security-popup-dismiss');

        function closeSecurityPopup() {
            securityPopup.classList.remove('is-visible');
            securityPopup.setAttribute('aria-hidden', 'true');
        }

        securityClose.addEventListener('click', closeSecurityPopup);
        securityDismiss.addEventListener('click', closeSecurityPopup);

        securityPopup.addEventListener('click', function (event) {
            if (event.target === securityPopup) {
                closeSecurityPopup();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeSecurityPopup();
            }
        });

        window.setTimeout(function () {
            securityPopup.classList.add('is-visible');
            securityPopup.setAttribute('aria-hidden', 'false');
        }, 3000);
    </script>
</body>
</html>
