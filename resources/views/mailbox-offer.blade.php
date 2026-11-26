<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Storage offer | ShecureInbox</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/shecureinbox.css') }}">
</head>
<body class="page">
    <div class="rainbow"></div>
    <header class="topbar">
        <a href="{{ route('landing') }}"><img src="{{ asset('images/shecureinbox-logo-text.png') }}" alt="ShecureInbox"></a>
        <span>Promotional demo</span>
    </header>

    <main class="wrap">
        <section class="panel">
            <div class="panel-banner" style="background:#e6f4ea">
                <div class="big" style="background:var(--green)" aria-hidden="true">&#9993;</div>
                <h1>Your mailbox is almost full</h1>
                <p>CloudNest Mail &middot; fictional promotional demo</p>
            </div>
            <div class="panel-body">
                <div class="meta">
                    <strong>From:</strong> CloudNest Mail Offers (fictional sender)<br>
                    <strong>Subject:</strong> Claim 100 GB of free storage before it expires
                </div>

                <p>Storage used: <strong>98%</strong></p>
                <div class="meter"><i></i></div>
                <p style="margin-top:20px">
                    Claim your <strong>free 100 GB upgrade</strong> now. This offer expires in
                    <span class="countdown" id="countdown">09:59</span>.
                </p>

                <button type="button" class="btn btn-primary btn-lg" id="claim-button">Claim my free storage</button>

                <div class="lesson" id="offer-lesson">
                    <h3>Pressure tactics spotted</h3>
                    <p>This was a simulated offer. Nothing was claimed and no information was collected.</p>
                    <strong>Warning signs in this message:</strong>
                    <ul>
                        <li>An alarming claim that your mailbox is almost full.</li>
                        <li>A countdown timer designed to rush your decision.</li>
                        <li>A "free" offer you never asked for.</li>
                        <li>A button that hides where it really leads &mdash; check the link before you click.</li>
                    </ul>
                    <p><strong>Remember:</strong> check your storage in your mail provider's official settings, not through an email link.</p>
                </div>
            </div>
        </section>

        <p style="text-align:center"><a class="btn btn-outline" href="{{ route('landing') }}">Back to ShecureInbox home</a></p>
        <p class="pagefoot">Fictional promotional message for an authorized academic simulation.</p>
    </main>

    <script>
        let seconds = 599;
        const el = document.getElementById('countdown');
        setInterval(function () {
            seconds = seconds > 0 ? seconds - 1 : 599;
            el.textContent = String(Math.floor(seconds / 60)).padStart(2, '0') + ':' + String(seconds % 60).padStart(2, '0');
        }, 1000);

        document.getElementById('claim-button').addEventListener('click', function () {
            document.getElementById('offer-lesson').style.display = 'block';
            this.style.display = 'none';
        });
    </script>
</body>
</html>
