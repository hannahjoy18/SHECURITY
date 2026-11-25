<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simulation Results | Shecurity</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            padding: 40px 20px;
            background: #f5f7fb;
            color: #172033;
            font-family: Arial, sans-serif;
        }

        main {
            max-width: 760px;
            margin: auto;
        }

        .card {
            margin-bottom: 20px;
            padding: 28px;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
        }

        h1 { margin-top: 0; font-size: 27px; }
        h2 { font-size: 19px; }

        .subtitle {
            color: #64748b;
            line-height: 1.6;
        }

        .label {
            color: #64748b;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .test-password {
            display: inline-block;
            padding: 12px 16px;
            border-radius: 8px;
            background: #f1f5f9;
            font-family: monospace;
            font-size: 18px;
            overflow-wrap: anywhere;
        }

        .warning {
            padding: 14px;
            border-left: 4px solid #2563eb;
            border-radius: 6px;
            background: #eff6ff;
            color: #1e40af;
            line-height: 1.6;
        }

        a {
            display: inline-block;
            margin-top: 8px;
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <main>
        <section class="card">
            <p class="label">Shecurity · Academic demonstration</p>
            <h1>Credential Capture Demonstration</h1>
            <p class="subtitle">
                This page demonstrates how exposed credentials can appear
                in a phishing scenario. The value below is predefined test
                data, not a password collected from a participant.
            </p>
        </section>

        <section class="card">
            <h2>Dummy account</h2>

            <p class="label">Test email</p>
            <p>demo.user@shecurity.test</p>

            <p class="label">Predefined test password</p>
            <p class="test-password">Shecurity-Demo-2026!</p>

            <p class="warning">
                Demonstration only. This is a fictional credential.
                Never use this password for a real account.
            </p>
        </section>

        <section class="card">
            <h2>Learning outcome</h2>
            <p class="subtitle">
                A convincing login page can encourage users to enter
                sensitive information. Check the website address, avoid
                suspicious links, and never reuse passwords.
            </p>

            <a href="{{ route('simulation') }}">Return to simulation</a>
            <br>
            <a href="{{ route('landing') }}">Return to Shecurity home</a>
        </section>
    </main>
</body>
</html>