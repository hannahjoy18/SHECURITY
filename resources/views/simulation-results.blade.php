<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulation Results | ShecureInbox</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/shecureinbox.css') }}">
</head>
<body class="page">
    <div class="rainbow"></div>
    <header class="topbar">
        <a href="{{ route('landing') }}"><img src="{{ asset('images/shecureinbox-logo-text.png') }}" alt="ShecureInbox"></a>
        <span>Academic demonstration</span>
    </header>

    <main class="wrap">
        <section class="panel"><div class="panel-body">
            <p class="label">ShecureInbox &middot; Academic demonstration</p>
            <h2 style="font-size:26px">Credential Capture Demonstration</h2>
            <p>
                This page demonstrates how exposed credentials can appear in a phishing scenario.
                The value below is predefined test data, not a password collected from a participant.
            </p>
        </div></section>

        <section class="panel"><div class="panel-body">
            <h2>Dummy account</h2>
            <p class="label">Test email</p>
            <p>demo.user@shecureinbox.test</p>
            <p class="label">Predefined test password</p>
            <p><span class="mono">ShecureInbox-Demo-2026!</span></p>
            <div class="note">Demonstration only. This is a fictional credential. Never use this password for a real account.</div>
        </div></section>

        <section class="panel"><div class="panel-body">
            <h2>Learning outcome</h2>
            <p>
                A convincing login page can encourage users to enter sensitive information. Check the
                website address, avoid suspicious links, and never reuse passwords.
            </p>
            <a class="btn btn-outline" href="{{ route('simulation') }}">Return to simulation</a>
            <a class="btn btn-primary" href="{{ route('landing') }}">Return to ShecureInbox home</a>
        </div></section>
    </main>
</body>
</html>
