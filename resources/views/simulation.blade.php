<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Simulated sign-in | ShecureInbox</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/shecureinbox.css') }}">
</head>
<body class="auth-page">
    <div class="rainbow"></div>
    <main class="auth-main">
        <section class="auth-card">
            <div>
                <a href="{{ route('landing') }}" class="logo" aria-label="ShecureInbox home">
                    <img src="{{ asset('images/shecureinbox-logo-text.png') }}" alt="ShecureInbox">
                </a>
                <h1>Sign in</h1>
                <p class="sub">Use your account to continue and review the requested account information.</p>
                <div class="note warn" style="margin-top:24px">
                    <strong>Training exercise:</strong> This is a simulated page, not a real account
                    service. The fields are pre-filled with predefined demo values &mdash; never enter
                    real credentials on a page you reached through an unexpected email.
                </div>
            </div>

            <form method="POST" action="{{ route('simulation.submit') }}">
                @csrf
                <div class="fld">
                    <input type="email" id="email" name="email" placeholder=" " value="demo.user@shecureinbox.test" readonly>
                    <label for="email">Email address</label>
                </div>
                <div class="fld">
                    <input type="password" id="password" name="password" placeholder=" " value="ShecureInbox-Demo-2026!" readonly>
                    <label for="password">Password</label>
                </div>
                <div class="form-actions">
                    <a href="{{ route('inbox') }}">Back to inbox</a>
                    <button type="submit" class="btn btn-primary">Next</button>
                </div>
            </form>
        </section>
    </main>
    <footer class="auth-footer"><span>&copy; {{ date('Y') }} ShecureInbox &middot; Fictional training page</span></footer>
</body>
</html>
