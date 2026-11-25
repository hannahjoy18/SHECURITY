<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Security Notice | Shecurity</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #202124;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 17px 7%;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            color: #1769aa;
            font-size: 23px;
            font-weight: 700;
        }

        .secure-label {
            color: #526174;
            font-size: 13px;
        }

        .container {
            max-width: 720px;
            margin: 55px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border: 1px solid #e1e7ef;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(30, 60, 90, .07);
        }

        .banner {
            background: #eaf3ff;
            padding: 28px;
            text-align: center;
        }

        .shield {
            width: 58px;
            height: 58px;
            margin: auto auto 14px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #d3e7ff;
            color: #145da0;
            font-size: 29px;
        }

        .banner h1 {
            margin: 0;
            color: #174a7e;
            font-size: 25px;
        }

        .content { padding: 30px; }

        .meta {
            color: #697586;
            font-size: 13px;
            line-height: 1.8;
            border-bottom: 1px solid #edf0f5;
            padding-bottom: 18px;
        }

        .content h2 {
            font-size: 20px;
            margin-top: 24px;
        }

        .content p {
            line-height: 1.7;
            color: #475467;
        }

        .notice {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            padding: 17px;
            margin: 22px 0;
        }

        .button {
            display: inline-block;
            background: #1769aa;
            color: white;
            padding: 13px 22px;
            border-radius: 7px;
            text-decoration: none;
            font-weight: 600;
            margin-top: 8px;
        }

        .button:hover { background: #10558d; }

        .disclaimer {
            color: #7b8794;
            font-size: 12px;
            text-align: center;
            line-height: 1.6;
            margin: 22px 0;
        }

        .lesson {
            display: none;
            margin-top: 24px;
            background: #fff8e7;
            border: 1px solid #f1d48b;
            border-radius: 9px;
            padding: 20px;
        }

        .lesson h3 { color: #805b00; }

        .lesson li {
            margin: 10px 0;
            line-height: 1.5;
        }

        footer {
            text-align: center;
            padding: 22px;
            color: #7b8794;
            font-size: 12px;
        }

        @media (max-width: 520px) {
            .topbar { padding: 16px 20px; }
            .secure-label { font-size: 11px; }
            .container { margin: 25px auto; }
            .banner { padding: 24px 16px; }
            .banner h1 { font-size: 22px; }
            .content { padding: 22px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand">Shecurity</div>
        <div class="secure-label">Email Security Awareness</div>
    </header>

    <main class="container">
        <section class="card">
            <div class="banner">
                <div class="shield" aria-hidden="true">&#9888;</div>
                <h1>Unusual Account Activity</h1>
                <p>A security notice for your email account</p>
            </div>

            <div class="content">
                <div class="meta">
                    <strong>From:</strong> Shecurity Security Team<br>
                    <strong>Subject:</strong> Please review your account activity
                </div>

                <h2>Let's make sure your account is safe.</h2>

                <p>
                    We noticed activity that may need your attention.
                    Review this notice carefully before taking action.
                </p>

                <div class="notice">
                    <strong>Recommended action</strong>
                    <p>
                        Review the notice and learn how to identify
                        suspicious account-security messages.
                    </p>
                </div>

                <a href="#awareness-lesson"
                   class="button"
                   id="review-button">
                    Review Security Notice
                </a>

                <div class="lesson" id="awareness-lesson">
                    <h3>Shecurity Awareness Check</h3>
                    <p>
                        This was a simulated phishing-awareness exercise.
                        No password or personal credentials were requested.
                    </p>
                    <strong>Warning signs to look for:</strong>
                    <ul>
                        <li>Unexpected warnings about account activity.</li>
                        <li>Messages that pressure you to act immediately.</li>
                        <li>Sender addresses or links that cannot be verified.</li>
                        <li>Requests to enter passwords after following an email link.</li>
                    </ul>
                    <p>
                        <strong>Remember:</strong> Open your email provider's
                        official website directly when checking a security alert.
                    </p>
                </div>
            </div>
        </section>

        <p class="disclaimer">
            Fictional security notice for an authorized academic simulation.
        </p>
    </main>

    <footer>
        Shecurity · Phishing Awareness Training
    </footer>

    <script>
        document.getElementById('review-button').addEventListener('click', function () {
            document.getElementById('awareness-lesson').style.display = 'block';
        });
    </script>
</body>
</html>