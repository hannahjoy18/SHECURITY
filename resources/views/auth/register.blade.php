<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account - ShecureInbox</title>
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
                <h1>Create your account</h1>
                <p class="sub">
                    Create an account to explore ShecureInbox's educational phishing simulations and
                    learn how to recognize suspicious online activity.
                </p>
                <ul class="points">
                    <li><i>&#10003;</i> Practice identifying suspicious emails.</li>
                    <li><i>&#10003;</i> Learn common signs of phishing.</li>
                    <li><i>&#10003;</i> Review feedback from learning activities.</li>
                </ul>
            </div>

            <form class="auth-form" id="register-form" method="POST" action="{{ route('register.store') }}">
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
                    <input type="text" id="name" name="name" placeholder=" " autocomplete="name" value="{{ old('name') }}" maxlength="255" required>
                    <label for="name">Full name</label>
                </div>

                <div class="fld">
                    <input type="email" id="email" name="email" placeholder=" " autocomplete="email" value="{{ old('email') }}" maxlength="255" required>
                    <label for="email">Email address</label>
                </div>

                <div class="fld-row">
                    <div class="fld">
                        <input type="tel" id="contact_number" name="contact_number" placeholder=" " autocomplete="tel" value="{{ old('contact_number') }}" maxlength="30" required>
                        <label for="contact_number">Contact number</label>
                    </div>
                    <div class="fld">
                        <select id="gender" name="gender" required>
                            <option value="" disabled {{ old('gender') ? '' : 'selected' }}></option>
                            @foreach (['Male', 'Female', 'Other', 'Prefer not to say'] as $g)
                                <option value="{{ $g }}" {{ old('gender') === $g ? 'selected' : '' }}>{{ $g }}</option>
                            @endforeach
                        </select>
                        <label for="gender">Gender</label>
                    </div>
                </div>

                <div class="fld">
                    <textarea id="address" name="address" placeholder=" " autocomplete="street-address" maxlength="255" required>{{ old('address') }}</textarea>
                    <label for="address">Address</label>
                </div>

                <div class="fld">
                    <input type="password" id="password" name="password" placeholder=" " autocomplete="new-password" required>
                    <label for="password">Password</label>
                    <button type="button" class="toggle" id="password-toggle" aria-label="Show password">Show</button>
                </div>

                <div class="fld">
                    <input type="password" id="password_confirmation" name="password_confirmation" placeholder=" " autocomplete="new-password" required>
                    <label for="password_confirmation">Confirm password</label>
                </div>

                <div class="form-actions">
                    <a href="{{ route('login') }}">Sign in instead</a>
                    <button type="submit" class="btn btn-primary">Create account</button>
                </div>
            </form>
        </section>
    </main>

    <footer class="auth-footer">
        <span>&copy; {{ date('Y') }} ShecureInbox</span>
        <a href="{{ route('landing') }}">Back to home</a>
    </footer>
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
</script>
</body>
</html>