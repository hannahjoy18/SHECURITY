<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Notice | ShecureInbox</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/shecureinbox.css') }}">
</head>
<body class="page">
    <div class="rainbow"></div>
    <header class="topbar">
        <a href="{{ route('landing') }}"><img src="{{ asset('images/shecureinbox-logo-text.png') }}" alt="ShecureInbox"></a>
        <span>Email Security Awareness</span>
    </header>

    <main class="wrap">
        <section class="panel">
            <div class="panel-banner">
                <div class="big" aria-hidden="true">&#9888;</div>
                <h1>Unusual Account Activity</h1>
                <p>A security notice for your email account</p>
            </div>

            <div class="panel-body">
                <div class="meta">
                    <strong>From:</strong> ShecureInbox Security Team<br>
                    <strong>Subject:</strong> Please review your account activity
                </div>

                <h2>Let's make sure your account is safe.</h2>
                <p>We noticed activity that may need your attention. Review this notice carefully before taking action.</p>

                <div class="note">
                    <strong>Recommended action</strong>
                    <p style="margin:6px 0 0">Review the notice and learn how to identify suspicious account-security messages.</p>
                </div>

                <a href="#awareness-lesson" class="btn btn-primary" id="review-button">Review Security Notice</a>

                <div class="lesson" id="awareness-lesson">
                    <h3>ShecureInbox Awareness Check</h3>
                    <p>This was a simulated phishing-awareness exercise. No password or personal credentials were requested.</p>
                    <strong>Warning signs to look for:</strong>
                    <ul>
                        <li>Unexpected warnings about account activity.</li>
                        <li>Messages that pressure you to act immediately.</li>
                        <li>Sender addresses or links that cannot be verified.</li>
                        <li>Requests to enter passwords after following an email link.</li>
                    </ul>
                    <p><strong>Remember:</strong> Open your email provider's official website directly when checking a security alert.</p>
                </div>
            </div>
        </section>

        <p class="pagefoot">Fictional security notice for an authorized academic simulation.</p>
    </main>

    <script>
        document.getElementById('review-button').addEventListener('click', function () {
            document.getElementById('awareness-lesson').style.display = 'block';
        });
    </script>
</body>
</html>
