<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="ShecureInbox helps you recognize phishing emails and deceptive websites through safe, interactive cybersecurity awareness training.">
    <title>ShecureInbox &mdash; Phishing Awareness Training</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/shecureinbox.css') }}">
</head>
<body>

<header class="nav">
    <a href="{{ route('landing') }}" class="brand" aria-label="ShecureInbox home">
        <img src="{{ asset('images/shecureinbox-logo-text.png') }}" alt="ShecureInbox">
    </a>

    <button class="menu-toggle" type="button" aria-label="Toggle navigation" aria-expanded="false" aria-controls="main-navigation">&#9776;</button>

    <nav id="main-navigation">
        <a href="#about">About</a>
        <a href="#simulation">Simulation</a>
        <a href="#features">Features</a>
    </nav>

    <div class="nav-actions">
        <a href="{{ route('login') }}" class="btn btn-text">Sign in</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Get started</a>
    </div>
</header>
<div class="rainbow"></div>

<main>
    <section class="hero">
        <div>
            <span class="eyebrow">PHISHING AWARENESS TRAINING</span>
            <h1>Stay safe.<br><em>Think before</em> you click.</h1>
            <p>
                Discover how phishing emails and deceptive websites work. Practice recognizing
                suspicious messages in a safe, interactive inbox built for learning.
            </p>
            <div class="hero-actions">
                <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Start learning &rarr;</a>
                <a href="#about" class="btn btn-outline btn-lg">Learn more</a>
            </div>
            <div class="trust-note"><i>&#10003;</i> Safe practice with fictional training accounts</div>
        </div>

        <div class="hero-art" aria-hidden="true">
            <div class="chip a"><i></i> Suspicious email detected</div>
            <img src="{{ asset('images/shecureinbox-logo.png') }}" alt="">
            <div class="chip b"><i></i> Learn to recognize the signs</div>
        </div>
    </section>

    <section class="ad-wrap" aria-labelledby="security-ad-title">
        <div class="ad">
            <div class="ad-icon" aria-hidden="true">!</div>
            <div class="ad-body">
                <span class="ad-label">NORTHSTAR ACCOUNT PROTECTION &middot; SPONSORED-STYLE DEMO</span>
                <h2 id="security-ad-title">Unusual sign-in activity detected</h2>
                <p>
                    A sign-in attempt may need your attention. Review the warning carefully and learn
                    how to verify security notifications before following a link.
                </p>
                <a href="{{ route('security-check') }}" class="btn btn-primary">Review account alert &rarr;</a>
            </div>
        </div>
    </section>

    <section class="section" id="about">
        <div class="section-head">
            <span class="eyebrow">UNDERSTAND PHISHING</span>
            <h2>Recognize the signs.<br>Protect your information.</h2>
            <p>
                Phishing uses misleading messages and websites to persuade people to reveal
                information or take unsafe actions. Learn what to look for before you respond.
            </p>
        </div>

        <div class="cards">
            <article class="card c-red">
                <div class="ci" aria-hidden="true">&#9993;</div>
                <h3>Suspicious emails</h3>
                <p>Examine the sender, unexpected requests, urgent language, and unusual attachments.</p>
            </article>
            <article class="card c-blue">
                <div class="ci" aria-hidden="true">&#8599;</div>
                <h3>Deceptive links</h3>
                <p>Learn why a familiar-looking message or link should not automatically be trusted.</p>
            </article>
            <article class="card c-green">
                <div class="ci" aria-hidden="true">&#10003;</div>
                <h3>Safer decisions</h3>
                <p>Practice checking warning signs before opening links or submitting information.</p>
            </article>
        </div>
    </section>

    <section class="section sim" id="simulation">
        <div>
            <span class="eyebrow">LEARN BY DOING</span>
            <h2>Experience a simulated phishing attempt.</h2>
            <p>
                Review a fictional email, inspect its details, and see how a suspicious link can lead
                to a deceptive website. Then learn which warning signs to look for.
            </p>
            <a href="{{ route('simulation') }}" class="btn btn-primary btn-lg">Try the simulation &rarr;</a>

            <article class="ad green" style="max-width:none">
                <div class="ad-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>
                    </svg>
                </div>
                <div class="ad-body">
                    <span class="ad-label">CLOUDNEST MAIL &middot; PROMOTIONAL DEMO</span>
                    <h2 style="font-size:22px">Running low on mailbox storage?</h2>
                    <p>
                        Explore this fictional storage offer and learn to spot pressure tactics,
                        unexpected offers, and suspicious links before taking action.
                    </p>
                    <a href="{{ route('mailbox-offer') }}" class="btn btn-primary">View the offer &rarr;</a>
                </div>
            </article>
        </div>

        <div class="steps">
            <div class="step c-red"><b>01</b><div><h3>Inspect the email</h3><p>Check its sender and message.</p></div></div>
            <div class="step c-blue"><b>02</b><div><h3>Make a decision</h3><p>Choose how to respond to the message.</p></div></div>
            <div class="step c-green"><b>03</b><div><h3>Review your results</h3><p>Understand the warning signs.</p></div></div>
        </div>
    </section>

    <section class="section" id="features">
        <div class="section-head">
            <span class="eyebrow">YOUR LEARNING JOURNEY</span>
            <h2>Build better online habits.</h2>
            <p>Simple, practical lessons can help you make more informed decisions when handling email.</p>
        </div>

        <div class="cards">
            <div class="card c-yellow"><div class="ci">1</div><h3>Inspect</h3><p>Look carefully at email details and links.</p></div>
            <div class="card c-blue"><div class="ci">2</div><h3>Identify</h3><p>Recognize common phishing warning signs.</p></div>
            <div class="card c-green"><div class="ci">3</div><h3>Improve</h3><p>Use feedback to strengthen your awareness.</p></div>
        </div>
    </section>

    <section class="cta">
        <span class="eyebrow">READY TO BEGIN?</span>
        <h2>A safer inbox starts with awareness.</h2>
        <p>Practice identifying phishing attempts in a controlled environment.</p>
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Create training account &rarr;</a>
    </section>
</main>

<footer class="footer">
    <a href="{{ route('landing') }}" aria-label="ShecureInbox home"><img src="{{ asset('images/shecureinbox-logo-text.png') }}" alt="ShecureInbox"></a>
    <p>Phishing awareness and cybersecurity education.</p>
    <p>Educational simulation using fictional messages and accounts.</p>
    <span class="copy">&copy; {{ date('Y') }} ShecureInbox</span>
</footer>

<script>
    (() => {
        const toggle = document.querySelector('.menu-toggle');
        const navigation = document.querySelector('#main-navigation');
        if (!toggle || !navigation) return;

        toggle.addEventListener('click', () => {
            const isOpen = navigation.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
            toggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Toggle navigation');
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
