<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Learn to recognize phishing emails and deceptive websites through safe, interactive cybersecurity awareness training.">
    <title>Shecurity — Phishing Awareness Training</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">

    <style>
        /* Featured account-security advertisement */
        .security-ad-section {
            padding: 12px 6% 32px;
            background: #fff;
        }

        .security-ad {
            position: relative;
            display: flex;
            align-items: center;
            gap: 24px;
            max-width: 1120px;
            margin: 0 auto;
            padding: 30px 32px;
            overflow: hidden;
            background: linear-gradient(115deg, #edf5ff 0%, #fff 75%);
            border: 1px solid #d6e6f8;
            border-radius: 18px;
            box-shadow: 0 12px 32px rgba(36, 83, 133, .08);
            transition: box-shadow .25s ease;
        }

        .security-ad:hover {
            box-shadow: 0 16px 38px rgba(36, 83, 133, .13);
        }

        .security-ad::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            right: 75px;
            top: -115px;
            border: 28px solid rgba(23, 105, 170, .06);
            border-radius: 50%;
            pointer-events: none;
        }

        .security-ad-icon {
            position: relative;
            z-index: 1;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 62px;
            height: 62px;
            color: #fff;
            background: #1769aa;
            border-radius: 17px;
            font-size: 34px;
            font-weight: 700;
            box-shadow: 0 6px 15px rgba(23, 105, 170, .2);
        }

        .security-ad-content {
            position: relative;
            z-index: 1;
            flex: 1;
            min-width: 0;
        }

        .security-ad-label {
            color: #1769aa;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .security-ad-content h2 {
            margin: 9px 0;
            color: #173d65;
            font-size: clamp(21px, 2.5vw, 28px);
            font-weight: 600;
            letter-spacing: -.5px;
            line-height: 1.3;
        }

        .security-ad-content p {
            max-width: 620px;
            margin: 0 0 19px;
            color: #617186;
            font-size: 14px;
            line-height: 1.75;
        }

        .security-ad-button,
        .mailbox-ad-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 12px 18px;
            color: #fff;
            background: #1769aa;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s ease, transform .2s ease;
        }

        .security-ad-button:hover,
        .mailbox-ad-button:hover {
            background: #10558d;
            transform: translateY(-1px);
        }

        .security-ad-button:focus-visible,
        .mailbox-ad-button:focus-visible,
        .menu-toggle:focus-visible {
            outline: 3px solid #83bafa;
            outline-offset: 3px;
        }

        .security-ad-badge {
            position: relative;
            z-index: 1;
            display: flex;
            flex-shrink: 0;
            flex-direction: column;
            gap: 5px;
            padding: 14px 17px;
            color: #526b86;
            background: rgba(255, 255, 255, .9);
            border: 1px solid #e0ebf7;
            border-radius: 12px;
            font-size: 12px;
            text-align: center;
        }

        .security-ad-badge span {
            color: #1769aa;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* Fictional mailbox promotion */
        .mailbox-ad {
            position: relative;
            display: flex;
            align-items: center;
            gap: 20px;
            margin-top: 24px;
            padding: 23px;
            overflow: hidden;
            background: linear-gradient(115deg, #f0f6ff 0%, #fff 75%);
            border: 1px solid #dce8f8;
            border-radius: 15px;
            box-shadow: 0 8px 24px rgba(36, 83, 133, .05);
            transition: box-shadow .25s ease, border-color .25s ease;
        }

        .mailbox-ad:hover {
            border-color: #b8d2f1;
            box-shadow: 0 12px 28px rgba(36, 83, 133, .1);
        }

        .mailbox-ad-icon {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            width: 54px;
            height: 54px;
            color: #1769aa;
            background: #e0edff;
            border-radius: 14px;
        }

        .mailbox-ad-icon svg {
            width: 28px;
            height: 28px;
        }

        .mailbox-ad-content {
            flex: 1;
            min-width: 0;
        }

        .mailbox-ad-label {
            color: #1769aa;
            font-size: 10px;
            font-weight: 800;
            letter-spacing: .8px;
        }

        .mailbox-ad-content h2 {
            margin: 7px 0;
            color: #173d65;
            font-size: clamp(18px, 2vw, 22px);
            font-weight: 600;
            line-height: 1.35;
        }

        .mailbox-ad-content p {
            margin: 0 0 15px;
            color: #617186;
            font-size: 13px;
            line-height: 1.7;
        }

        .mailbox-ad-button {
            padding: 10px 15px;
        }

        .mailbox-ad-visual {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 9px;
            flex-shrink: 0;
            width: 112px;
            min-height: 112px;
            color: #526b86;
            background: rgba(255, 255, 255, .85);
            border: 1px solid #e0ebf7;
            border-radius: 14px;
            font-size: 11px;
            font-weight: 600;
        }

        .mailbox-ad-circle {
            display: grid;
            place-items: center;
            width: 53px;
            height: 53px;
            color: #2563eb;
            background: #e8f1ff;
            border-radius: 50%;
        }

        .mailbox-ad-circle svg {
            width: 30px;
            height: 30px;
        }

        /* Accessible mobile navigation */
        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            color: #243b53;
            background: #f3f7fc;
            border: 1px solid #e0e8f2;
            border-radius: 9px;
            font-size: 22px;
            cursor: pointer;
        }

        @media (max-width: 850px) {
            .navbar {
                position: relative;
                flex-wrap: wrap;
            }

            .menu-toggle {
                display: inline-flex;
                margin-left: auto;
            }

            .navbar nav {
                display: none;
                order: 3;
                flex-basis: 100%;
                flex-direction: column;
                align-items: stretch;
                gap: 0;
                padding-top: 10px;
            }

            .navbar nav.is-open {
                display: flex;
            }

            .navbar nav a {
                padding: 12px 4px;
            }

            .nav-actions {
                margin-left: 12px;
            }

            .security-ad-section {
                padding: 8px 5% 25px;
            }

            .security-ad {
                gap: 18px;
                padding: 25px;
            }

            .security-ad-badge {
                display: none;
            }

            .mailbox-ad {
                gap: 15px;
                padding: 20px;
            }

            .mailbox-ad-visual {
                display: none;
            }
        }

        @media (max-width: 600px) {
            .nav-actions {
                gap: 8px;
            }

            .security-ad {
                align-items: flex-start;
                gap: 14px;
                padding: 19px;
            }

            .security-ad-icon {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                font-size: 25px;
            }

            .security-ad-content {
                flex-basis: calc(100% - 58px);
            }

            .security-ad-label {
                font-size: 9px;
                letter-spacing: .6px;
            }

            .security-ad-content h2 {
                font-size: 21px;
            }

            .security-ad-content p {
                font-size: 13px;
            }

            .security-ad-button {
                padding: 11px 13px;
                font-size: 12px;
            }

            .mailbox-ad {
                align-items: flex-start;
                flex-wrap: wrap;
                gap: 13px;
                padding: 17px;
            }

            .mailbox-ad-icon {
                width: 44px;
                height: 44px;
                border-radius: 11px;
            }

            .mailbox-ad-content {
                flex-basis: calc(100% - 57px);
            }

            .mailbox-ad-label {
                font-size: 9px;
                letter-spacing: .5px;
            }

            .mailbox-ad-content h2 {
                font-size: 19px;
            }

            .mailbox-ad-content p {
                font-size: 13px;
            }

            .mailbox-ad-button {
                padding: 10px 13px;
                font-size: 12px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .security-ad,
            .security-ad-button,
            .mailbox-ad,
            .mailbox-ad-button {
                transition: none;
            }
        }
    </style>
</head>
<body>

<header class="navbar">
    <a href="{{ route('landing') }}" class="brand">
        <span class="gmail-mark" aria-hidden="true">S</span>
        <span>Shecurity</span>
    </a>

    <button
        class="menu-toggle"
        type="button"
        aria-label="Toggle navigation"
        aria-expanded="false"
        aria-controls="main-navigation"
    >☰</button>

    <nav id="main-navigation">
        <a href="#about">About</a>
        <a href="#simulation">Simulation</a>
        <a href="#features">Features</a>
    </nav>

    <div class="nav-actions">
        <a href="{{ route('login') }}" class="sign-in">Sign in</a>
        <a href="{{ route('register') }}" class="get-started">Get started</a>
    </div>
</header>

<main>
    <!-- Hero section -->
    <section class="hero">
        <div class="hero-copy">
            <span class="eyebrow">PHISHING AWARENESS TRAINING</span>

            <h1>Stay safe.<br>Think before you click.</h1>

            <p>
                Discover how phishing emails and deceptive websites work.
                Practice recognizing suspicious messages in a safe,
                interactive training environment.
            </p>

            <div class="hero-actions">
                <a href="{{ route('register') }}" class="primary-button">
                    Start learning <span aria-hidden="true">→</span>
                </a>
                <a href="#about" class="text-button">Learn more</a>
            </div>

            <div class="trust-note">
                <span class="check" aria-hidden="true">✓</span>
                Safe practice with fictional training accounts
            </div>
        </div>

        <div class="hero-art" aria-hidden="true">
            <div class="floating-label label-top">
                <span class="status-dot"></span>
                Suspicious email detected
            </div>

            <div class="email-window">
                <div class="window-toolbar">
                    <span></span><span></span><span></span>
                </div>

                <div class="email-preview">
                    <div class="email-icon">✉</div>

                    <div class="email-lines">
                        <div class="line line-wide"></div>
                        <div class="line line-medium"></div>
                    </div>

                    <div class="email-warning">
                        <div class="warning-symbol">!</div>
                        <div>
                            <strong>Check before you click</strong>
                            <p>Is this message really trustworthy?</p>
                        </div>
                    </div>

                    <div class="line line-wide"></div>
                    <div class="line line-short"></div>
                    <div class="fake-link"></div>
                </div>
            </div>

            <div class="floating-label label-bottom">
                <span class="shield">✓</span>
                Learn to recognize the signs
            </div>
        </div>
    </section>

    <!-- Featured fictional security advertisement -->
    <section class="security-ad-section" aria-labelledby="security-ad-title">
        <div class="security-ad">
            <div class="security-ad-icon" aria-hidden="true">!</div>

            <div class="security-ad-content">
                <span class="security-ad-label">
                    NORTHSTAR ACCOUNT PROTECTION · SPONSORED-STYLE DEMO
                </span>

                <h2 id="security-ad-title">
                    Unusual sign-in activity detected
                </h2>

                <p>
                    A sign-in attempt may need your attention. Review the
                    warning carefully and learn how to verify security
                    notifications before following a link.
                </p>

                <a href="{{ route('security-check') }}"
                   class="security-ad-button">
                    Review account alert
                    <span aria-hidden="true">→</span>
                </a>
            </div>

            <div class="security-ad-badge">
                <span>SECURITY</span>
                Account notice
            </div>
        </div>
    </section>

    <!-- About section -->
    <section class="about section" id="about">
        <div class="section-heading">
            <span class="eyebrow">UNDERSTAND PHISHING</span>
            <h2>Recognize the signs.<br>Protect your information.</h2>
            <p>
                Phishing uses misleading messages and websites to persuade
                people to reveal information or take unsafe actions.
                Learn what to look for before you respond.
            </p>
        </div>

        <div class="about-grid">
            <article class="info-card">
                <div class="card-icon purple" aria-hidden="true">✉</div>
                <h3>Suspicious emails</h3>
                <p>
                    Examine the sender, unexpected requests, urgent
                    language, and unusual attachments.
                </p>
            </article>

            <article class="info-card">
                <div class="card-icon blue" aria-hidden="true">⌕</div>
                <h3>Deceptive links</h3>
                <p>
                    Learn why a familiar-looking message or link
                    should not automatically be trusted.
                </p>
            </article>

            <article class="info-card">
                <div class="card-icon green" aria-hidden="true">✓</div>
                <h3>Safer decisions</h3>
                <p>
                    Practice checking warning signs before opening
                    links or submitting information.
                </p>
            </article>
        </div>
    </section>

    <!-- Simulation section -->
    <section class="simulation section" id="simulation">
        <div class="simulation-copy">
            <span class="eyebrow">LEARN BY DOING</span>

            <h2>Experience a simulated phishing attempt.</h2>

            <p>
                Review a fictional email, inspect its details, and see how
                a suspicious link can lead to a deceptive website.
                Then learn which warning signs to look for.
            </p>

            <a href="{{ route('simulation') }}" class="primary-button">
                Try the simulation <span aria-hidden="true">→</span>
            </a>

            <!-- Secondary fictional mailbox advertisement -->
            <article class="mailbox-ad">
                <div class="mailbox-ad-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                        <path d="m3 7 9 6 9-6"/>
                    </svg>
                </div>

                <div class="mailbox-ad-content">
                    <span class="mailbox-ad-label">
                        CLOUDNEST MAIL · PROMOTIONAL DEMO
                    </span>

                    <h2>Running low on mailbox storage?</h2>

                    <p>
                        Explore this fictional storage offer and learn to
                        spot pressure tactics, unexpected offers, and
                        suspicious links before taking action.
                    </p>

                    <!-- Corrected destination -->
                    <a href="{{ route('mailbox-offer') }}"
                       class="mailbox-ad-button">
                        View the offer
                        <span aria-hidden="true">→</span>
                    </a>
                </div>

                <div class="mailbox-ad-visual" aria-hidden="true">
                    <div class="mailbox-ad-circle">
                        <svg viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round" stroke-linejoin="round">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                    </div>
                    <span>Storage offer</span>
                </div>
            </article>
        </div>

        <div class="steps-card">
            <div class="step">
                <span class="step-number">01</span>
                <div>
                    <h3>Inspect the email</h3>
                    <p>Check its sender and message.</p>
                </div>
            </div>

            <div class="step">
                <span class="step-number">02</span>
                <div>
                    <h3>Make a decision</h3>
                    <p>Choose how to respond to the message.</p>
                </div>
            </div>

            <div class="step">
                <span class="step-number">03</span>
                <div>
                    <h3>Review your results</h3>
                    <p>Understand the warning signs.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Features section -->
    <section class="features section" id="features">
        <div class="section-heading">
            <span class="eyebrow">YOUR LEARNING JOURNEY</span>
            <h2>Build better online habits.</h2>
            <p>
                Simple, practical lessons can help you make more
                informed decisions when handling email.
            </p>
        </div>

        <div class="feature-grid">
            <div class="feature-item">
                <span class="feature-number">01</span>
                <h3>Inspect</h3>
                <p>Look carefully at email details and links.</p>
            </div>

            <div class="feature-item">
                <span class="feature-number">02</span>
                <h3>Identify</h3>
                <p>Recognize common phishing warning signs.</p>
            </div>

            <div class="feature-item">
                <span class="feature-number">03</span>
                <h3>Improve</h3>
                <p>Use feedback to strengthen your awareness.</p>
            </div>
        </div>
    </section>

    <!-- Final call to action -->
    <section class="cta">
        <span class="eyebrow">READY TO BEGIN?</span>
        <h2>A safer inbox starts with awareness.</h2>
        <p>
            Practice identifying phishing attempts in a controlled environment.
        </p>

        <a href="{{ route('register') }}" class="primary-button">
            Create training account <span aria-hidden="true">→</span>
        </a>
    </section>
</main>

<footer class="footer">
    <a href="{{ route('landing') }}" class="brand">
        <span class="gmail-mark" aria-hidden="true">S</span>
        <span>Shecurity</span>
    </a>

    <p>Phishing awareness and cybersecurity education.</p>
    <p>Educational simulation using fictional messages and accounts.</p>
    <span class="copyright">© {{ date('Y') }} Shecurity</span>
</footer>

<script>
    (() => {
        const toggle = document.querySelector('.menu-toggle');
        const navigation = document.querySelector('#main-navigation');

        if (!toggle || !navigation) return;

        toggle.addEventListener('click', () => {
            const isOpen = navigation.classList.toggle('is-open');

            toggle.setAttribute('aria-expanded', String(isOpen));
            toggle.setAttribute(
                'aria-label',
                isOpen ? 'Close navigation' : 'Toggle navigation'
            );
        });

        navigation.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                navigation.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Toggle navigation');
            });
        });
    })();
</script>

</body>
</html>
