<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inbox | Shecurity</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f6f8fc;
            color: #202124;
        }

        header {
            height: 70px;
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 0 28px;
            background: white;
            border-bottom: 1px solid #dadce0;
        }

        .brand {
            color: #1a73e8;
            font-size: 23px;
            font-weight: bold;
            white-space: nowrap;
        }

        .search {
            width: 100%;
            max-width: 600px;
            padding: 13px 18px;
            background: #f1f3f4;
            border: none;
            border-radius: 24px;
            font-size: 14px;
        }

        .layout {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        aside {
            width: 230px;
            padding: 28px 16px;
            flex-shrink: 0;
        }

        .compose {
            display: block;
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 16px;
            background: #c2e7ff;
            color: #001d35;
            font-weight: bold;
            text-decoration: none;
        }

        .folder {
            padding: 13px 16px;
            margin-bottom: 5px;
            border-radius: 24px;
            font-size: 14px;
        }

        .folder.active {
            background: #d3e3fd;
            font-weight: bold;
        }

        main {
            flex: 1;
            min-width: 0;
            padding: 24px;
        }

        .inbox-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            min-height: 400px;
        }

        h1 {
            font-size: 23px;
            margin: 0 0 8px;
        }

        .description {
            color: #5f6368;
            font-size: 14px;
            margin-bottom: 24px;
            line-height: 1.6;
        }

        .email {
            display: flex;
            align-items: center;
            gap: 16px;
            padding: 20px 12px;
            border-top: 1px solid #e8eaed;
            cursor: pointer;
        }

        .avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #d3e3fd;
            color: #174ea6;
            font-weight: bold;
            flex-shrink: 0;
        }

        .email-content {
            flex: 1;
            min-width: 0;
        }

        .sender {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 6px;
        }

        .subject {
            font-size: 14px;
            margin-bottom: 5px;
        }

        .preview {
            color: #5f6368;
            font-size: 13px;
            line-height: 1.5;
        }

        .tag {
            display: inline-block;
            margin-top: 9px;
            padding: 5px 8px;
            border-radius: 5px;
            background: #fce8e6;
            color: #b3261e;
            font-size: 11px;
        }

        .open-btn {
            border: none;
            border-radius: 20px;
            padding: 10px 15px;
            background: #1a73e8;
            color: white;
            cursor: pointer;
            white-space: nowrap;
        }

        .message {
            display: none;
            border-top: 1px solid #e8eaed;
            padding: 24px 12px;
            line-height: 1.7;
        }

        .message h2 {
            font-size: 20px;
        }

        .sender-details {
            color: #5f6368;
            font-size: 13px;
        }

        .training-notice {
            margin: 20px 0;
            padding: 12px;
            background: #fff4ce;
            border-radius: 8px;
            font-size: 13px;
        }

        .suspicious-link {
            display: inline-block;
            margin-top: 12px;
            color: #1a73e8;
            text-decoration: underline;
            font-weight: bold;
        }

        .back-btn {
            margin-top: 15px;
            border: 1px solid #dadce0;
            background: white;
            border-radius: 20px;
            padding: 10px 15px;
            cursor: pointer;
        }

        @media (max-width: 650px) {
            header {
                padding: 0 14px;
                gap: 14px;
            }

            .brand {
                font-size: 18px;
            }

            aside {
                width: 65px;
                padding: 20px 8px;
            }

            .compose {
                padding: 12px 5px;
                font-size: 11px;
                text-align: center;
            }

            .folder {
                padding: 12px 5px;
                font-size: 11px;
                overflow-wrap: anywhere;
            }

            main {
                padding: 12px;
            }

            .inbox-card {
                padding: 16px 12px;
            }

            .email {
                gap: 9px;
            }

            .open-btn {
                padding: 8px 10px;
                font-size: 12px;
            }

            .search {
                min-width: 0;
            }
        }
    </style>
</head>

<body>
<header>
    <div class="brand">S Shecurity</div>
    <input class="search" type="search"
           placeholder="Search training messages"
           aria-label="Search training messages">
</header>

<div class="layout">
    <aside>
        <a class="compose" href="#inbox">✉ Compose</a>
        <div class="folder active">📥 Inbox</div>
        <div class="folder">⭐ Starred</div>
        <div class="folder">🕒 Snoozed</div>
        <div class="folder">📤 Sent</div>
    </aside>

    <main>
        <section class="inbox-card" id="inbox">
            <h1>Inbox</h1>
            <p class="description">
                Welcome to the Shecurity email-awareness exercise.
                Open the fictional message below and inspect it carefully.
            </p>

            <div class="email" id="emailRow">
                <div class="avatar">S</div>

                <div class="email-content">
                    <div class="sender">Shecurity Account Team (Training)</div>
                    <div class="subject">
                        Action requested: review your account
                    </div>
                    <div class="preview">
                        Please review this training message and decide
                        whether its request seems trustworthy.
                    </div>
                    <span class="tag">TRAINING EXAMPLE</span>
                </div>

                <button class="open-btn" id="openEmail" type="button">
                    Open email
                </button>
            </div>

            <article class="message" id="message">
                <h2>Action requested: review your account</h2>

                <p class="sender-details">
                    From: Shecurity Account Team (fictional sender)<br>
                    To: Training participant
                </p>

                <div class="training-notice">
                    <strong>Training exercise:</strong>
                    This is a fictional message created for cybersecurity
                    awareness practice.
                </div>

                <p>Hello,</p>

                <p>
                    This example message asks you to review an account
                    through a link. In real life, unexpected account
                    requests should be checked carefully before taking
                    action.
                </p>

                <p>
                    Before clicking a link, inspect the sender's address,
                    check the destination, and verify the request through
                    an official channel you already trust.
                </p>

                <a class="suspicious-link"
                   href="{{ route('simulation') }}"
                   id="trainingLink">
                    Continue to the simulated sign-in page →
                </a>

                <p>
                    <small>
                        The next page is part of the Shecurity training
                        exercise, not a real account service.
                    </small>
                </p>

                <button class="back-btn" id="backToInbox" type="button">
                    ← Back to inbox
                </button>
            </article>
        </section>
    </main>
</div>


<script>
    const emailRow = document.getElementById('emailRow');
    const message = document.getElementById('message');
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    document.getElementById('openEmail').addEventListener('click', async () => {
        try {
            const response = await fetch(
                "{{ route('simulation.email-opened') }}",
                {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'text/html'
                    }
                }
            );

            if (!response.ok) {
                throw new Error('Could not record the email-open event.');
            }

            emailRow.style.display = 'none';
            message.style.display = 'block';
        } catch (error) {
            alert('Unable to record this training activity. Please try again.');
            console.error(error);
        }
    });

    document.getElementById('trainingLink').addEventListener('click', async (event) => {
        event.preventDefault();

        const link = event.currentTarget;

        try {
            const response = await fetch(
                "{{ route('simulation.link-clicked') }}",
                {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'text/html'
                    },
                    redirect: 'follow'
                }
            );

            if (!response.ok) {
                throw new Error('Could not record the link-click event.');
            }

            window.location.assign(response.url);
        } catch (error) {
            alert('Unable to continue the training simulation. Please try again.');
            console.error(error);
        }
    });

    document.getElementById('backToInbox').addEventListener('click', () => {
        message.style.display = 'none';
        emailRow.style.display = 'flex';
    });
</script>
</body>
</html>
