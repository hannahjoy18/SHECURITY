<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account - Shecurity</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>
    <main class="auth-wrapper">
        <section class="auth-panel register-panel">
            <a href="{{ route('landing') }}" class="auth-brand" aria-label="Shecurity home">
                <span class="logo">S</span>
                <span>Shecurity</span>
            </a>

            <section class="auth-intro">
                <p class="eyebrow">START LEARNING</p>
                <h1>Build safer online habits.</h1>
                <p class="intro-description">
                    Create an account to explore Shecurity's educational phishing
                    simulations and learn how to recognize suspicious online activity.
                </p>

                <ul class="intro-points">
                    <li>
                        <span class="point-check" aria-hidden="true">✓</span>
                        Practice identifying suspicious emails.
                    </li>
                    <li>
                        <span class="point-check" aria-hidden="true">✓</span>
                        Learn common signs of phishing.
                    </li>
                    <li>
                        <span class="point-check" aria-hidden="true">✓</span>
                        Review feedback from learning activities.
                    </li>
                </ul>
            </section>

            <section class="auth-content">
                <div class="form-heading">
                    <h2>Create your account</h2>
                    <p>Enter your details to get started.</p>
                </div>

                <form
                    class="auth-form"
                    id="register-form"
                    method="POST"
                    action="{{ route('register.store') }}"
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
                        <label for="name">Full name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            placeholder="Enter your full name"
                            autocomplete="name"
                            value="{{ old('name') }}"
                            maxlength="255"
                            required
                        >
                    </div>

                    <div class="field">
                        <label for="email">Email address</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Enter your email address"
                            autocomplete="email"
                            value="{{ old('email') }}"
                            maxlength="255"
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
                                placeholder="Create a password"
                                autocomplete="new-password"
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

                    <div class="field">
                        <label for="password_confirmation">Confirm password</label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Enter your password again"
                            autocomplete="new-password"
                            required
                        >
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('login') }}" class="auth-link">
                            Already registered?
                        </a>

                        <button type="submit" class="button">
                            Create account
                        </button>
                    </div>
                </form>
            </section>
        </section>

        <footer class="auth-footer">
            <span>© {{ date('Y') }} Shecurity</span>
            <a href="{{ route('landing') }}">Back to home</a>
        </footer>
    </main>

    <script>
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
    </script>
</body>
</html>
