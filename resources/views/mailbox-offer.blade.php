
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A safe, interactive Shecurity phishing-awareness training demonstration.">
    <title>CloudNest Mail — Storage Offer | Shecurity</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            color: #202124;
            background: #f4f7fb;
        }

        a {
            color: inherit;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            padding: 18px 7%;
            background: #fff;
            border-bottom: 1px solid #e6eaf0;
        }

        .brand {
            color: #2457c5;
            font-size: 21px;
            font-weight: 700;
            text-decoration: none;
        }

        .demo-label {
            color: #6b7280;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-align: right;
        }

        .page {
            width: min(960px, 92%);
            margin: 44px auto;
        }

        .notice {
            margin-bottom: 24px;
            padding: 12px 16px;
            border: 1px solid #f1d28b;
            border-radius: 10px;
            background: #fff8e7;
            color: #805b12;
            font-size: 13px;
            line-height: 1.6;
        }

        .offer {
            overflow: hidden;
            border: 1px solid #e5eaf2;
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 12px 35px rgba(27, 48, 82, 0.07);
        }

        .offer-header {
            padding: 38px 36px;
            color: #fff;
            background: linear-gradient(135deg, #173f8f, #3976df);
        }

        .eyebrow {
            margin: 0 0 15px;
            color: #dce8ff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1.5px;
        }

        h1 {
            max-width: 580px;
            margin: 0 0 14px;
            font-size: clamp(28px, 5vw, 42px);
            line-height: 1.15;
        }

        .subtitle {
            max-width: 570px;
            margin: 0;
            color: #eaf1ff;
            font-size: 16px;
            line-height: 1.7;
        }

        .offer-content {
            padding: 32px 36px 36px;
        }

        .storage-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 12px;
        }

        .storage-row strong {
            font-size: 15px;
        }

        .storage-row span {
            color: #697386;
            font-size: 13px;
        }

        .progress {
            height: 10px;
            overflow: hidden;
            border-radius: 20px;
            background: #e9edf4;
        }

        .progress-fill {
            width: 92%;
            height: 100%;
            border-radius: inherit;
            background: #e5a13a;
        }

        .storage-note {
            margin: 10px 0 28px;
            color: #697386;
            font-size: 13px;
            line-height: 1.6;
        }

        .plan {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
            padding: 22px;
            border: 1px solid #dce5f5;
            border-radius: 12px;
            background: #f8faff;
        }

        .plan h2 {
            margin: 0 0 7px;
            font-size: 19px;
        }

        .plan p {
            margin: 0;
            color: #697386;
            font-size: 13px;
            line-height: 1.6;
        }

        .price {
            flex-shrink: 0;
            color: #2457c5;
            font-size: 26px;
            font-weight: 700;
            text-align: right;
        }

        .price small {
            display: block;
            margin-top: 4px;
            color: #697386;
            font-size: 12px;
            font-weight: 400;
        }

        .offer-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            width: 100%;
            min-height: 48px;
            padding: 13px 20px;
            border: 0;
            border-radius: 9px;
            background: #2457c5;
            color: #fff;
            font-size: 15px;
            font-weight: 700;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .offer-button:hover {
            background: #1946a7;
        }

        .fine-print {
            margin: 15px 0 0;
            color: #7a8392;
            font-size: 12px;
            line-height: 1.6;
            text-align: center;
        }

        .learning {
            display: none;
            margin-top: 22px;
            padding: 24px;
            border: 1px solid #b8dfc6;
            border-radius: 12px;
            background: #f0fbf4;
        }

        .learning.visible {
            display: block;
        }

        .learning h2 {
            margin: 0 0 12px;
            color: #17663a;
            font-size: 21px;
        }

        .learning p,
        .learning li {
            color: #315744;
            font-size: 14px;
            line-height: 1.7;
        }

        .learning ul {
            padding-left: 20px;
        }

        .back-link {
            display: inline-block;
            margin-top: 25px;
            color: #2457c5;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        footer {
            padding: 25px 16px;
            color: #7a8392;
            font-size: 12px;
            line-height: 1.7;
            text-align: center;
        }

        @media (max-width: 600px) {
            .topbar {
                padding: 16px 5%;
            }

            .brand {
                font-size: 18px;
            }

            .demo-label {
                max-width: 130px;
                font-size: 10px;
            }

            .page {
                margin: 25px auto;
            }

            .offer-header {
                padding: 28px 22px;
            }

            .offer-content {
                padding: 24px 20px;
            }

            .plan {
                align-items: flex-start;
                flex-direction: column;
                gap: 14px;
                padding: 18px;
            }

            .price {
                text-align: left;
            }

            .storage-row {
                align-items: flex-start;
                flex-direction: column;
                gap: 6px;
            }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('landing') }}">CloudNest Mail</a>
        <span class="demo-label">SHECURITY TRAINING DEMO</span>
    </header>

    <main class="page">
        <div class="notice">
            <strong>Training environment:</strong>
            This fictional offer is part of Shecurity's phishing-awareness exercise.
            No purchase or account sign-in is required.
        </div>

        <section class="offer" aria-labelledby="offer-title">
            <div class="offer-header">
                <p class="eyebrow">CLOUDNEST MAIL · STORAGE NOTICE</p>
                <h1 id="offer-title">Running low on mailbox storage?</h1>
                <p class="subtitle">
                    Keep your inbox organized with additional space for messages,
                    attachments, and important files.
                </p>
            </div>

            <div class="offer-content">
                <div class="storage-row">
                    <strong>Mailbox storage</strong>
                    <span>4.6 GB of 5 GB used</span>
                </div>

                <div
                    class="progress"
                    role="progressbar"
                    aria-label="Mailbox storage used"
                    aria-valuenow="92"
                    aria-valuemin="0"
                    aria-valuemax="100"
                >
                    <div class="progress-fill"></div>
                </div>

                <p class="storage-note">
                    This storage information is fictional and is shown only
                    to demonstrate how a promotional message may create urgency.
                </p>

                <div class="plan">
                    <div>
                        <h2>CloudNest Plus</h2>
                        <p>More space for your digital life.</p>
                        <p>Illustrative plan · No real subscription</p>
                    </div>

                    <div class="price">
                        ₱99
                        <small>per month · demo price</small>
                    </div>
                </div>

                <button
                    class="offer-button"
                    id="offer-button"
                    type="button"
                    aria-expanded="false"
                    aria-controls="learning-panel"
                >
                    Review this offer
                    <span aria-hidden="true">→</span>
                </button>

                <p class="fine-print">
                    Fictional service and pricing. This page does not process
                    payments or request login credentials.
                </p>

                <section
                    class="learning"
                    id="learning-panel"
                    aria-live="polite"
                    aria-labelledby="learning-title"
                >
                    <h2 id="learning-title">What should I check?</h2>
                    <p>
                        You reached a training example. Before trusting a real
                        storage warning or promotional offer, pause and check:
                    </p>
                    <ul>
                        <li><strong>The sender:</strong> Does the sender's address match the real service?</li>
                        <li><strong>The website:</strong> Is the domain correct and official?</li>
                        <li><strong>The urgency:</strong> Is the message pressuring you to act immediately?</li>
                        <li><strong>The offer:</strong> Can you verify it by opening the service's official website independently?</li>
                    </ul>
                    <p>
                        Never enter your password or payment details through an
                        unexpected link. This demonstration does not collect either.
                    </p>
                </section>
            </div>
        </section>

        <a class="back-link" href="{{ route('landing') }}">
            ← Return to Shecurity homepage
        </a>
    </main>

    <footer>
        Shecurity · Phishing Awareness Training
        <br>
        CloudNest Mail is a fictional brand created for educational use.
    </footer>

    <script>
        const offerButton = document.getElementById('offer-button');
        const learningPanel = document.getElementById('learning-panel');

        offerButton.addEventListener('click', function () {
            const isVisible = learningPanel.classList.toggle('visible');

            offerButton.setAttribute('aria-expanded', String(isVisible));
            offerButton.innerHTML = isVisible
                ? 'Hide safety tips <span aria-hidden="true">↑</span>'
                : 'Review this offer <span aria-hidden="true">→</span>';

            if (isVisible) {
                learningPanel.scrollIntoView({
                    behavior: 'smooth',
                    block: 'nearest'
                });
            }
        });
    </script>
</body>
</html>
