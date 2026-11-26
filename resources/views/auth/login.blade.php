<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in - ShecureInbox</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/shecureinbox.css') }}">
</head>
<body>
<div class="auth-page">
    <div class="rainbow"></div>
    <main class="auth-main">
        <section class="auth-card">
            <div>
                <a href="{{ route('landing') }}" class="logo" aria-label="ShecureInbox home">
                    <img src="{{ asset('images/shecureinbox-logo-text.png') }}" alt="ShecureInbox">
                </a>
                <h1>Sign in</h1>
                <p class="sub">
                    Continue exploring ShecureInbox, an educational platform designed to help you
                    recognize phishing attempts and stay safer online.
                </p>
                <ul class="points">
                    <li><i>&#10003;</i> Learn to recognize suspicious messages.</li>
                    <li><i>&#10003;</i> Practice identifying common phishing warning signs.</li>
                    <li><i>&#10003;</i> Improve your online security awareness.</li>
                </ul>
            </div>

            <form class="auth-form" id="login-form" method="POST" action="{{ route('login.store') }}">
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

                <div class="fld">
                    <input type="email" id="email" name="email" placeholder=" " autocomplete="username" value="{{ old('email') }}" required>
                    <label for="email">Email address</label>
                </div>

                <div class="fld">
                    <input type="password" id="password" name="password" placeholder=" " autocomplete="current-password" required>
                    <label for="password">Password</label>
                    <button type="button" class="toggle" id="password-toggle" aria-label="Show password">Show</button>
                </div>

                <div class="form-actions">
                    <a href="{{ route('register') }}">Create account</a>
                    <button type="submit" class="btn btn-primary">Sign in</button>
                </div>
            </form>
        </section>
    </main>

    <footer class="auth-footer">
        <span>&copy; {{ date('Y') }} ShecureInbox</span>
        <a href="{{ route('landing') }}">Back to home</a>
    </footer>
</div>

<!-- Security awareness popup -->
<div class="security-popup-overlay" id="security-popup-overlay" role="dialog" aria-modal="true"
     aria-labelledby="security-popup-title" aria-describedby="security-popup-description" aria-hidden="true">
    <section class="security-popup">
        <div class="security-popup-accent"></div>
        <button type="button" class="security-popup-close" id="security-popup-close" aria-label="Close security notice">&times;</button>
        <img src="{{ asset('images/shecureinbox-logo.png') }}" alt="">
        <span class="security-popup-label">SHECUREINBOX SECURITY NOTICE</span>
        <h2 id="security-popup-title">Protect Your Account</h2>
        <p class="security-popup-description" id="security-popup-description">
            Security alerts can look convincing. Explore this interactive notice to learn how to
            recognize suspicious messages and stay safer online.
        </p>
        <a href="{{ route('security-check') }}" class="security-popup-cta">Review Security Notice &rarr;</a>
        <button type="button" class="security-popup-dismiss" id="security-popup-dismiss">Maybe later</button>
    </section>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const passwordToggle = document.getElementById('password-toggle');

    passwordToggle.addEventListener('click', function () {
        const isPasswordHidden = passwordInput.type === 'password';
        passwordInput.type = isPasswordHidden ? 'text' : 'password';
        passwordToggle.textContent = isPasswordHidden ? 'Hide' : 'Show';
        passwordToggle.setAttribute('aria-label', isPasswordHidden ? 'Hide password' : 'Show password');
    });

    const securityPopup = document.getElementById('security-popup-overlay');

    function closeSecurityPopup() {
        securityPopup.classList.remove('is-visible');
        securityPopup.setAttribute('aria-hidden', 'true');
    }

    document.getElementById('security-popup-close').addEventListener('click', closeSecurityPopup);
    document.getElementById('security-popup-dismiss').addEventListener('click', closeSecurityPopup);
    securityPopup.addEventListener('click', function (event) {
        if (event.target === securityPopup) closeSecurityPopup();
    });
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeSecurityPopup();
    });

    window.setTimeout(function () {
        securityPopup.classList.add('is-visible');
        securityPopup.setAttribute('aria-hidden', 'false');
    }, 3000);
</script>
</body>
</html>
