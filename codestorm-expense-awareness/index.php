<?php
session_start();
if (isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CODESTORM PULSE | Experience Financial Liftoff</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="editorial-body">
    <!-- Scroll Progress Bar -->
    <div class="scroll-progress" id="scrollProgress"></div>

    <!-- Top Navigation Bar (Clean Editorial Header) -->
    <header class="editorial-nav">
        <div class="nav-left">
            <a href="#top" class="brand-link">
                <span class="brand-mark"><i class="fa-solid fa-bolt-lightning"></i></span>
                <span class="brand-wordmark">CodeStorm <small>PULSE</small></span>
            </a>
            <nav class="nav-links">
                <a href="#quote-section">Mindset</a>
                <a href="#money-flow">Live Money Motion</a>
                <a href="#auth-section">Get Started</a>
            </nav>
        </div>

        <div class="nav-right">
            <button type="button" class="btn-outline-pill open-auth-btn" data-mode="login">Login</button>
            <button type="button" class="btn-solid-pill open-auth-btn" data-mode="register">Register</button>
        </div>
    </header>

    <!-- Announcement Pill Strip -->
    <div class="announcement-bar" id="top">
        <span class="badge-new">NEW</span>
        <span>Team CodeStorm Expense Awareness Engine for Students</span>
        <a href="#auth-section" class="open-auth-link" data-mode="register">Set monthly budget &rarr;</a>
    </div>

    <!-- Hero Headline + Quote + Login/Register CTA Buttons -->
    <section class="editorial-hero" id="quote-section">
        <div class="hero-inner">
            <p class="hero-quote-tag">“Money saving is the first step — awareness turns every rupee into a choice.”</p>
            <h1 class="hero-display-title">
                Experience clarity with <span class="typewriter-wrap"><span id="typewriterText">next-gen</span><span class="caret"></span></span> expense awareness
            </h1>
            <p class="hero-subcopy">
                Track manual or sample student expenses, spot <strong>Needs vs. Wants vs. Impulse</strong> leaks as you scroll, and set your monthly budget in seconds.
            </p>

            <div class="hero-cta-row">
                <button type="button" class="btn-solid-pill btn-lg open-auth-btn" data-mode="login">
                    <i class="fa-solid fa-right-to-bracket"></i> Login to Account
                </button>
                <button type="button" class="btn-outline-pill btn-lg open-auth-btn" data-mode="register">
                    <i class="fa-solid fa-user-plus"></i> Register Free
                </button>
                <button type="button" class="btn-ghost-link" id="btnQuickDemo">
                    Try Instant Demo &rarr;
                </button>
            </div>
        </div>
    </section>

    <!-- Scroll-Driven Live Money Animation Stage -->
    <section class="money-scroll-stage" id="money-flow">
        <div class="scroll-sticky-frame">
            <div class="stage-header">
                <span class="stage-kicker"><i class="fa-solid fa-arrow-down-up-lock"></i> SCROLL TO ANIMATE MONEY FLOW</span>
                <h2 id="scrollStageHeadline">Scroll down to watch your monthly allowance move &amp; compound</h2>
                <p id="scrollStageCaption">Coins, notes, and savings pulses respond live to your scroll position.</p>
            </div>

            <!-- Interactive Live Money Canvas & Floating Currency Elements -->
            <div class="money-stage-viewport" id="moneyViewport">
                <canvas id="moneyParticleCanvas"></canvas>

                <!-- Floating Animated Currency Cards Driven by Scroll -->
                <div class="floating-money coin-1" data-speed="0.65" data-rotate="18">
                    <span class="curr-sym">₹</span>
                    <span class="curr-tag">Need • Transit</span>
                </div>
                <div class="floating-money bill-1" data-speed="-0.5" data-rotate="-12">
                    <span class="curr-amount">₹15,000</span>
                    <span class="curr-tag">Monthly Budget</span>
                </div>
                <div class="floating-money coin-2" data-speed="0.85" data-rotate="-24">
                    <span class="curr-sym">$</span>
                    <span class="curr-tag">Savings Vault</span>
                </div>
                <div class="floating-money bill-2" data-speed="-0.7" data-rotate="14">
                    <span class="curr-amount">-₹420</span>
                    <span class="curr-tag">Impulse Alert</span>
                </div>
                <div class="floating-money coin-3" data-speed="0.55" data-rotate="22">
                    <span class="curr-sym">€</span>
                    <span class="curr-tag">Awareness +12</span>
                </div>

                <!-- Center Animated Vault / Meter -->
                <div class="center-money-pulse" id="centerMoneyPulse">
                    <div class="pulse-ring-outer"></div>
                    <div class="vault-core">
                        <span class="vault-label">SCROLL SAVINGS SIMULATION</span>
                        <div class="vault-value" id="scrollSimulatedSavings">₹0</div>
                        <small class="vault-sub" id="scrollPhaseLabel">Keep scrolling down...</small>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Login & Register Section (Gmail Authentication) -->
    <section class="auth-section" id="auth-section">
        <div class="auth-section-header">
            <span class="stage-kicker">STEP 1 • GMAIL ACCOUNT ACCESS</span>
            <h2>Login or Register via Gmail</h2>
            <p>Sign in with your Gmail address or register a new student account to configure and store your monthly expense budget.</p>
        </div>

        <div class="auth-card" id="authCard">
            <div class="auth-tabs">
                <button type="button" class="auth-tab active" id="tabLogin" data-target="loginForm">
                    <i class="fa-solid fa-right-to-bracket"></i> Gmail Login
                </button>
                <button type="button" class="auth-tab" id="tabRegister" data-target="registerForm">
                    <i class="fa-solid fa-user-plus"></i> Gmail Register
                </button>
            </div>

            <div id="authAlert" class="auth-alert" style="display:none;"></div>

            <!-- GMAIL LOGIN FORM -->
            <form id="loginForm" class="auth-form active">
                <div class="form-group">
                    <label>Gmail Address</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" required placeholder="student@gmail.com" value="alex@gmail.com">
                    </div>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" required placeholder="Enter your password" value="codestorm123">
                    </div>
                </div>

                <button type="submit" class="btn-solid-pill btn-block">
                    <span>Login with Gmail</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>

            <!-- GMAIL REGISTER FORM -->
            <form id="registerForm" class="auth-form">
                <div class="form-group">
                    <label>Full Name</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-user"></i>
                        <input type="text" name="name" required placeholder="e.g., Aarav Mehta">
                    </div>
                </div>

                <div class="form-group">
                    <label>Gmail Address</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-envelope"></i>
                        <input type="email" name="email" required placeholder="yourname@gmail.com">
                    </div>
                </div>

                <div class="form-group">
                    <label>Create Password</label>
                    <div class="input-icon-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" minlength="6" required placeholder="Minimum 6 characters">
                    </div>
                </div>

                <button type="submit" class="btn-solid-pill btn-block">
                    <span>Register with Gmail</span>
                    <i class="fa-solid fa-user-check"></i>
                </button>
            </form>
        </div>
    </section>

    <script src="assets/js/landing.js"></script>
</body>
</html>
