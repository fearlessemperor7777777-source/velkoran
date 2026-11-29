
<?php
declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#274245">
    <meta name="description" content="VELKORAN is a personal safety platform with emergency SOS, nearby safety, safe rides, live maps and Guardian AI.">

    <title>VELKORAN | Your Safety. Your Control.</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="site-background">
    <div class="background-glow glow-one"></div>
    <div class="background-glow glow-two"></div>
    <div class="background-grid"></div>
</div>

<!-- NAVIGATION -->

<header class="main-header">
    <div class="nav-container">

        <a href="index.php" class="brand">
            <span class="brand-symbol">V</span>
            <span class="brand-name">VELKORAN<span class="brand-dot">.</span></span>
        </a>

        <nav class="desktop-nav" id="desktopNav">
            <a href="index.php" class="nav-link active">Home</a>
            <a href="#platform" class="nav-link">Platform</a>
            <a href="nearby-safety.php" class="nav-link">Nearby Safety</a>
            <a href="safe-ride.php" class="nav-link">Safe Ride</a>
            <a href="live-map.php" class="nav-link">Live Map</a>
            <a href="about.php" class="nav-link">About</a>
        </nav>

        <div class="nav-actions">
            <a href="login.php" class="nav-login">Sign In</a>
            <a href="register.php" class="nav-register">Get Started <span>↗</span></a>

            <button class="mobile-menu-button" id="mobileMenuButton" type="button" aria-label="Open navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>

    </div>
</header>

<main>

    <!-- HERO SECTION -->

    <section class="hero-section">

        <div class="hero-content">

            <div class="eyebrow">
                <span class="eyebrow-dot"></span>
                PERSONAL SAFETY. REIMAGINED.
            </div>

            <h1>
                Your Safety.
                <span class="hero-highlight">Your Control.</span>
            </h1>

            <p class="hero-description">
                One connected platform for personal protection.
                Access emergency assistance, discover nearby safe places,
                monitor journeys and stay connected with your guardians.
            </p>

            <div class="hero-actions">
                <a href="sos.php" class="primary-button">
                    <span class="button-pulse"></span>
                    <span>OPEN EMERGENCY SOS</span>
                    <span class="button-arrow">↗</span>
                </a>

                <a href="#platform" class="secondary-button">
                    Explore Platform <span>↓</span>
                </a>
            </div>

            <div class="hero-trust">
                <span class="trust-icon">✦</span>
                <span>Technology designed around personal safety</span>
            </div>

        </div>

        <div class="hero-visual">

            <div class="orbit orbit-one"></div>
            <div class="orbit orbit-two"></div>
            <div class="orbit orbit-three"></div>

            <div class="hero-glass-card">

                <div class="hero-card-top">
                    <span class="status-indicator"></span>
                    <span>SAFETY CONTROL CENTER</span>
                    <span class="hero-card-menu">•••</span>
                </div>

                <div class="hero-sos-container">
                    <div class="hero-sos-ring ring-one"></div>
                    <div class="hero-sos-ring ring-two"></div>

                    <a href="sos.php" class="hero-sos-button" aria-label="Open emergency SOS">
                        <span class="sos-symbol">SOS</span>
                        <span class="sos-subtitle">EMERGENCY</span>
                    </a>
                </div>

                <div class="hero-card-bottom">
                    <div>
                        <span class="mini-label">YOUR SAFETY</span>
                        <strong>Starts here.</strong>
                    </div>
                    <span class="hero-card-icon">↗</span>
                </div>

            </div>

            <div class="floating-card floating-card-top">
                <span class="floating-icon">⌖</span>
                <div>
                    <strong>Live Location</strong>
                    <small>GPS-enabled tools</small>
                </div>
            </div>

            <div class="floating-card floating-card-bottom">
                <span class="floating-icon">✧</span>
                <div>
                    <strong>Guardian AI</strong>
                    <small>Smart safety assistance</small>
                </div>
            </div>

        </div>

    </section>

    <!-- FEATURE INTRO -->

    <section class="intro-strip">
        <div class="intro-strip-item">
            <span class="intro-number">01</span>
            <span>Emergency Support</span>
        </div>

        <div class="intro-strip-item">
            <span class="intro-number">02</span>
            <span>Journey Protection</span>
        </div>

        <div class="intro-strip-item">
            <span class="intro-number">03</span>
            <span>Intelligent Assistance</span>
        </div>

        <div class="intro-strip-item">
            <span class="intro-number">04</span>
            <span>Location Awareness</span>
        </div>
    </section>

    <!-- PLATFORM FEATURES -->

    <section class="platform-section section-padding" id="platform">

        <div class="section-heading">
            <div>
                <span class="section-kicker">THE VELKORAN ECOSYSTEM</span>
                <h2>Safety, in every direction.</h2>
            </div>

            <p>
                Explore connected safety tools built to help you
                prepare, navigate and respond to difficult situations.
            </p>
        </div>

        <div class="feature-grid">

            <a href="sos.php" class="feature-card feature-card-large">
                <div class="feature-card-top">
                    <span class="feature-icon">✳</span>
                    <span class="feature-number">01 / EMERGENCY</span>
                </div>

                <div class="feature-card-content">
                    <h3>Emergency SOS</h3>
                    <p>
                        Prepare an emergency alert with your personal
                        details, emergency description and GPS location.
                    </p>
                    <span class="feature-link">Open SOS <span>↗</span></span>
                </div>

                <div class="feature-decoration sos-decoration">SOS</div>
            </a>

            <a href="nearby-safety.php" class="feature-card">
                <div class="feature-card-top">
                    <span class="feature-icon">⌖</span>
                    <span class="feature-number">02 / DISCOVER</span>
                </div>

                <div class="feature-card-content">
                    <h3>Nearby Safety</h3>
                    <p>
                        Discover nearby police stations, hospitals,
                        pharmacies and other useful safety locations.
                    </p>
                    <span class="feature-link">Explore Nearby <span>↗</span></span>
                </div>
            </a>

            <a href="safe-ride.php" class="feature-card">
                <div class="feature-card-top">
                    <span class="feature-icon">↗</span>
                    <span class="feature-number">03 / JOURNEY</span>
                </div>

                <div class="feature-card-content">
                    <h3>Safe Ride</h3>
                    <p>
                        Plan journeys, share trip information with
                        trusted guardians and monitor your arrival time.
                    </p>
                    <span class="feature-link">Plan a Journey <span>↗</span></span>
                </div>
            </a>

            <a href="live-map.php" class="feature-card">
                <div class="feature-card-top">
                    <span class="feature-icon">◎</span>
                    <span class="feature-number">04 / LOCATION</span>
                </div>

                <div class="feature-card-content">
                    <h3>Live Satellite Map</h3>
                    <p>
                        View geographic surroundings, explore locations
                        and use supported satellite map layers.
                    </p>
                    <span class="feature-link">Open Live Map <span>↗</span></span>
                </div>
            </a>

            <a href="guardian-ai.php" class="feature-card feature-card-highlight">
                <div class="feature-card-top">
                    <span class="feature-icon">✧</span>
                    <span class="feature-number">05 / INTELLIGENCE</span>
                </div>

                <div class="feature-card-content">
                    <h3>Guardian AI</h3>
                    <p>
                        An intelligent safety assistant for guidance,
                        emergency preparation and helpful information.
                    </p>
                    <span class="feature-link">Meet Guardian AI <span>↗</span></span>
                </div>

                <div class="feature-decoration ai-decoration">AI</div>
            </a>

            <a href="fake-call.php" class="feature-card">
                <div class="feature-card-top">
                    <span class="feature-icon">◉</span>
                    <span class="feature-number">06 / PERSONAL</span>
                </div>

                <div class="feature-card-content">
                    <h3>Fake Call</h3>
                    <p>
                        Schedule a simulated incoming call with
                        customizable caller details and ringtone.
                    </p>
                    <span class="feature-link">Set Up Fake Call <span>↗</span></span>
                </div>
            </a>

            <a href="drone.php" class="feature-card">
                <div class="feature-card-top">
                    <span class="feature-icon">⌁</span>
                    <span class="feature-number">07 / AERIAL SAFETY</span>
                </div>

                <div class="feature-card-content">
                    <h3>Drone Safety</h3>
                    <p>
                        Explore the VELKORAN drone safety concept
                        and its supported monitoring capabilities.
                    </p>
                    <span class="feature-link">Explore Drone <span>↗</span></span>
                </div>
            </a>

            <a href="history.php" class="feature-card">
                <div class="feature-card-top">
                    <span class="feature-icon">◷</span>
                    <span class="feature-number">08 / YOUR ACCOUNT</span>
                </div>

                <div class="feature-card-content">
                    <h3>Safety History</h3>
                    <p>
                        Access your account's emergency records
                        and previously submitted safety requests.
                    </p>
                    <span class="feature-link">View History <span>↗</span></span>
                </div>
            </a>

        </div>

    </section>

    <!-- HOW IT WORKS -->

    <section class="how-section section-padding">

        <div class="how-panel">

            <div class="how-heading">
                <span class="section-kicker">SIMPLE. CONNECTED. ACCESSIBLE.</span>
                <h2>Your safety journey<br>starts with three steps.</h2>
                <p>
                    A simple way to access your personal safety tools
                    whenever you need them.
                </p>
            </div>

            <div class="steps-list">

                <div class="step-item">
                    <span class="step-number">01</span>
                    <div>
                        <h3>Create your account</h3>
                        <p>Register and set up your personal safety profile.</p>
                    </div>
                </div>

                <div class="step-item">
                    <span class="step-number">02</span>
                    <div>
                        <h3>Set up your safety tools</h3>
                        <p>Explore guardians, location settings and emergency preferences.</p>
                    </div>
                </div>

                <div class="step-item">
                    <span class="step-number">03</span>
                    <div>
                        <h3>Access help when needed</h3>
                        <p>Use SOS, nearby safety, Safe Ride and other available tools.</p>
                    </div>
                </div>

            </div>

        </div>

    </section>

    <!-- DRONE FEATURE -->

    <section class="drone-section section-padding">

        <div class="drone-content">
            <span class="section-kicker">AERIAL SAFETY TECHNOLOGY</span>

            <h2>Safety beyond<br>the ground.</h2>

            <p>
                Discover the VELKORAN drone initiative, designed to
                explore aerial monitoring, location awareness and
                technology-assisted safety operations.
            </p>

            <a href="drone.php" class="secondary-button">
                Explore Drone Technology <span>↗</span>
            </a>
        </div>

        <div class="drone-visual">
            <div class="drone-orbit"></div>
            <div class="drone-orbit drone-orbit-two"></div>
            <div class="drone-center">✧</div>
            <span class="drone-coordinate">AERIAL TECHNOLOGY</span>
        </div>

    </section>

    <!-- FINAL CTA -->

    <section class="final-cta-section">
        <div class="final-cta">
            <span class="section-kicker">TAKE CONTROL OF YOUR SAFETY</span>

            <h2>Be prepared.<br><span>Stay connected.</span></h2>

            <p>
                Create your VELKORAN account and explore
                the personal safety platform.
            </p>

            <div class="final-cta-actions">
                <a href="register.php" class="primary-button">
                    Create Your Account <span>↗</span>
                </a>

                <a href="sos.php" class="cta-sos-link">
                    Open Emergency SOS →
                </a>
            </div>
        </div>
    </section>

</main>

<!-- FOOTER -->

<footer class="main-footer">

    <div class="footer-main">

        <div class="footer-brand">
            <a href="index.php" class="brand">
                <span class="brand-symbol">V</span>
                <span class="brand-name">VELKORAN<span class="brand-dot">.</span></span>
            </a>

            <p>
                Your Safety. Your Control.
                A connected approach to personal safety technology.
            </p>
        </div>

        <div class="footer-column">
            <h4>Platform</h4>
            <a href="sos.php">Emergency SOS</a>
            <a href="nearby-safety.php">Nearby Safety</a>
            <a href="safe-ride.php">Safe Ride</a>
            <a href="live-map.php">Live Map</a>
        </div>

        <div class="footer-column">
            <h4>Technology</h4>
            <a href="guardian-ai.php">Guardian AI</a>
            <a href="fake-call.php">Fake Call</a>
            <a href="drone.php">Drone Safety</a>
        </div>

        <div class="footer-column">
            <h4>Account</h4>
            <a href="login.php">Sign In</a>
            <a href="register.php">Create Account</a>
            <a href="profile.php">My Profile</a>
            <a href="about.php">About VELKORAN</a>
        </div>

    </div>

    <div class="footer-bottom">
        <span>© <?php echo date('Y'); ?> VELKORAN. All rights reserved.</span>
        <span>Built for a safer connected world.</span>
    </div>

</footer>

<script src="script.js"></script>

</body>
</html>
