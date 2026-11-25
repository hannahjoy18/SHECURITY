<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="A safe, interactive Shecurity phishing-awareness training demonstration.">
    <title>Sign in | Shecurity</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #f6f8fc;
            font-family: Arial, sans-serif;
            color: #202124;
        }

        .home-link {
            position: absolute;
            top: 24px;
            left: 6%;
            color: #1a73e8;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .home-link:hover {
            text-decoration: underline;
        }

        .home-link:focus-visible {
            outline: 3px solid #83bafa;
            outline-offset: 4px;
            border-radius: 3px;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            padding: 40px 32px;
            background: white;
            border: 1px solid #dadce0;
            border-radius: 18px;
            text-align: center;
        }

        .logo {
            color: #1a73e8;
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 24px;
        }

        h1 {
            font-size: 25px;
            font-weight: 400;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #5f6368;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .field {
            text-align: left;
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 14px;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #dadce0;
            border-radius: 7px;
            font-size: 15px;
            outline: none;
        }

        input:focus {
            border: 2px solid #1a73e8;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap input {
            padding-right: 65px;
        }

        .toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #1a73e8;
            cursor: pointer;
            font-size: 12px;
        }

        .submit-btn {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #1a73e8;
            color: white;
            font-size: 15px;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #1558b0;
        }

        .notice {
            display: none;
            margin-top: 20px;
            padding: 14px;
            border-radius: 8px;
            background: #e8f0fe;
            color: #174ea6;
            font-size: 14px;
            line-height: 1.5;
            text-align: left;
        }

        .notice p {
            margin-bottom: 0;
        }

        .footer {
            margin-top: 26px;
            color: #5f6368;
            font-size: 12px;
        }

        .training-label {
            margin-top: 16px;
            color: #5f6368;
            font-size: 12px;
        }

        @media (max-width: 480px) {
            .home-link {
                top: 14px;
                left: 20px;
            }

            .login-card {
                margin-top: 45px;
                padding: 32px 22px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                scroll-behavior: auto !important;
            }
        }
    </style>
</head>
<body>
    <!-- Return to the Shecurity landing page -->
    <a href="{{ route('landing') }}" class="home-link">
        &larr; Back to Home
    </a>

    <main class="login-card">
        <div class="logo">S Shecurity</div>

        <h1>Sign in</h1>
        <p class="subtitle">Continue to your account</p>

        <form id="simulationForm">
            <div class="field">
                <label for="email">Email address</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    autocomplete="off"
                    placeholder="Enter a training email"
                    required
                >
            </div>

            <div class="field">
                <label for="password">Password</label>

                <div class="password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        placeholder="Enter a fictional password"
                        required
                    >

                    <button
                        class="toggle"
                        type="button"
                        id="togglePassword"
                        aria-controls="password"
                        aria-label="Show password"
                    >
                        Show
                    </button>
                </div>
            </div>

            <button class="submit-btn" type="submit">
                Sign in
            </button>
        </form>

        <div class="notice" id="notice" role="status" aria-live="polite">
            <strong>Phishing awareness demonstration</strong>
            <p>
                This is a training simulation. Never enter your real
                password on a suspicious website. Your password was
                not sent or saved.
            </p>
        </div>

        <p class="training-label">
            Academic phishing-awareness simulation
        </p>

        <div class="footer">
            Shecurity · Learn to recognize phishing
        </div>
    </main>

    <script>
        const password = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');
        const form = document.getElementById('simulationForm');
        const notice = document.getElementById('notice');
        const submitButton = form.querySelector('.submit-btn');

        toggle.addEventListener('click', function () {
            const isHidden = password.type === 'password';

            password.type = isHidden ? 'text' : 'password';
            toggle.textContent = isHidden ? 'Hide' : 'Show';
            toggle.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );
        });

        form.addEventListener('submit', function (event) {
            event.preventDefault();

            // Clear the password immediately.
            // No credentials are transmitted or stored.
            password.value = '';

            notice.style.display = 'block';
            submitButton.textContent = 'Simulation completed';
            submitButton.disabled = true;
            submitButton.style.cursor = 'default';

            notice.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        });
    </script>
</body>
</html>