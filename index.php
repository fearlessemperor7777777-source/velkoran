
<?php
// VELKORAN — Main Homepage
// Keep this opening PHP tag at the very beginning of the file.
$year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#274245">
    <meta name="description" content="VELKORAN is an intelligent people safety platform featuring SOS, nearby safety services, Safe Ride, live maps, Guardian AI and drone safety.">

    <title>VELKORAN | Safety Beyond Boundaries</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">
    <div class="container">
        <a href="index.php" class="logo">VELKORAN<span>.</span></a>

        <button class="menu-toggle" id="menuToggle"
                type="button"
                aria-label="Toggle navigation"
                aria-expanded="false">
            ☰
        </button>

        <nav id="mainNav">
            <a href="index.php">Home</a>
            <a href="about.php">About</a>
            <a href="sos.php">SOS</a>
            <a href="nearby-safety.php">Nearby Safety</a>
            <a href="safe-ride.php">Safe Ride</a>
            <a href="live-map.php">Live Map</a>
            <a href="guardian-ai.php">Guardian AI</a>
            <a href="login.php">Login</a>
        </nav>
    </div>
</header>

<main>

<!-- HERO SECTION -->
<section class="hero">
    <div class="container">

        <div class="hero-content reveal">
            <p class="eyebrow">THE FUTURE OF PEOPLE SAFETY</p>

            <h1>
                Safety Beyond<br>
                <span>Boundaries.</span>
            </h1>

            <p class="hero-description">
                A connected safety ecosystem designed to help people
                stay informed, prepared and connected through intelligent
                technology.
            </p>

            <div class="hero-actions">
                <a href="sos.php" class="button button-primary">
                    Activate SOS →
                </a>

                <a href="about.php" class="button button-secondary">
                    Discover VELKORAN
                </a>
            </div>

            <div class="hero-note">
                <span class="status-dot"></span>
                Intelligent safety. Connected protection.
            </div>
        </div>

        <div class="hero-visual reveal">

            <div class="hero-orbit orbit-one"></div>
            <div class="hero-orbit orbit-two"></div>

            <div class="hero-center">
                <div class="hero-symbol">V</div>
                <p>VELKORAN</p>
                <span>SAFETY ECOSYSTEM</span>
            </div>

            <div class="floating-card floating-card-one">
                <span>01</span>
                <strong>Emergency SOS</strong>
                <small>Emergency assistance access</small>
            </div>

            <div class="floating-card floating-card-two">
                <span>02</span>
                <strong>Live Location</strong>
                <small>Location awareness</small>
            </div>

            <div class="floating-card floating-card-three">
                <span>03</span>
                <strong>Guardian AI</strong>
                <small>Intelligent safety guidance</small>
            </div>

        </div>

    </div>
</section>

<!-- INTRODUCTION -->
<section class="section introduction">
    <div class="container">

        <div class="section-heading reveal">
            <p class="eyebrow">ABOUT VELKORAN</p>

            <h2>
                One Platform.<br>
                <span>Multiple Layers of Safety.</span>
            </h2>

            <p>
                VELKORAN brings essential safety tools together in one
                digital ecosystem. From emergency alerts and nearby
                safety services to journey assistance and intelligent
                guidance, our platform explores a connected approach
                to everyday safety.
            </p>
        </div>

    </div>
</section>

<!-- FEATURES -->
<section class="section features-section">
    <div class="container">

        <div class="section-heading reveal">
            <p class="eyebrow">EXPLORE THE ECOSYSTEM</p>

            <h2>
                Designed for a<br>
                <span>Safer Tomorrow.</span>
            </h2>

            <p>
                Explore the technologies and tools available
                throughout the VELKORAN platform.
            </p>
        </div>

        <div class="feature-grid">

            <a href="sos.php" class="feature-card reveal">
                <div class="feature-icon">⌁</div>
                <span class="feature-number">01 / EMERGENCY</span>
                <h3>Emergency SOS</h3>
                <p>
                    Access the emergency alert form and share
                    your location details when requesting help.
                </p>
                <span class="feature-link">Explore feature →</span>
            </a>

            <a href="nearby-safety.php" class="feature-card reveal">
                <div class="feature-icon">◎</div>
                <span class="feature-number">02 / DISCOVERY</span>
                <h3>Nearby Safety</h3>
                <p>
                    Find mapped police stations, hospitals,
                    pharmacies, fire stations and clinics.
                </p>
                <span class="feature-link">Explore feature →</span>
            </a>

            <a href="safe-ride.php" class="feature-card reveal">
                <div class="feature-icon">↗</div>
                <span class="feature-number">03 / JOURNEY</span>
                <h3>Safe Ride</h3>
                <p>
                    Plan your journey, view your route and share
                    your location snapshot with a trusted contact.
                </p>
                <span class="feature-link">Explore feature →</span>
            </a>

            <a href="live-map.php" class="feature-card reveal">
                <div class="feature-icon">◉</div>
                <span class="feature-number">04 / LOCATION</span>
                <h3>Live Satellite Map</h3>
                <p>
                    Explore satellite imagery and street maps,
                    search destinations and view GPS coordinates.
                </p>
                <span class="feature-link">Explore feature →</span>
            </a>

            <a href="guardian-ai.php" class="feature-card reveal">
                <div class="feature-icon">✧</div>
                <span class="feature-number">05 / INTELLIGENCE</span>
                <h3>Guardian AI</h3>
                <p>
                    Get safety guidance, emergency preparation
                    tips and practical recommendations.
                </p>
                <span class="feature-link">Explore feature →</span>
            </a>

            <a href="fake-call.php" class="feature-card reveal">
                <div class="feature-icon">☎</div>
                <span class="feature-number">06 / PERSONAL SAFETY</span>
                <h3>Fake Call</h3>
                <p>
                    Use a simulated incoming-call screen
                    as a personal safety convenience.
                </p>
                <span class="feature-link">Explore feature →</span>
            </a>

            <a href="drone.php" class="feature-card reveal">
                <div class="feature-icon">✈</div>
                <span class="feature-number">07 / AERIAL TECHNOLOGY</span>
                <h3>Drone Safety</h3>
                <p>
                    Discover the VELKORAN drone safety concept
                    and its potential aerial assistance features.
                </p>
                <span class="feature-link">Explore feature →</span>
            </a>

            <a href="history.php" class="feature-card reveal">
                <div class="feature-icon">◷</div>
                <span class="feature-number">08 / ACTIVITY</span>
                <h3>Activity History</h3>
                <p>
                    Explore the activity-history section
                    for available platform records.
                </p>
                <span class="feature-link">Explore feature →</span>
            </a>

            <a href="profile.php" class="feature-card reveal">
                <div class="feature-icon">♙</div>
                <span class="feature-number">09 / PERSONALIZATION</span>
                <h3>User Profile</h3>
                <p>
                    Access your account and manage your
                    available profile information.
                </p>
                <span class="feature-link">Explore feature →</span>
            </a>

        </div>
    </div>
</section>

<!-- DRONE SECTION -->
<section class="section drone-section">
    <div class="container">

        <div class="drone-content reveal">
            <p class="eyebrow">NEXT-GENERATION TECHNOLOGY</p>

            <h2>
                Beyond Ground.<br>
                <span>Into the Future.</span>
            </h2>

            <p>
                VELKORAN explores the integration of drone technology
                into a connected safety ecosystem, opening possibilities
                for aerial observation and emergency-support concepts.
            </p>

            <a href="drone.php" class="button button-primary">
                Discover Drone Safety →
            </a>
        </div>

    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section how-section">
    <div class="container">

        <div class="section-heading reveal">
            <p class="eyebrow">SIMPLE. CONNECTED. ACCESSIBLE.</p>

            <h2>
                How <span>VELKORAN Works.</span>
            </h2>
        </div>

        <div class="steps-grid">

            <div class="step-card reveal">
                <span>01</span>
                <h3>Access</h3>
                <p>
                    Open the safety tools you need from
                    the VELKORAN platform.
                </p>
            </div>

            <div class="step-card reveal">
                <span>02</span>
                <h3>Connect</h3>
                <p>
                    Use available location and journey-sharing
                    features to stay connected.
                </p>
            </div>

            <div class="step-card reveal">
                <span>03</span>
                <h3>Stay Aware</h3>
                <p>
                    Use safety information and guidance
                    to make informed decisions.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- CTA -->
<section class="section cta-section">
    <div class="container">

        <div class="cta-card reveal">
            <p class="eyebrow">YOUR SAFETY MATTERS</p>

            <h2>
                Stay Prepared.<br>
                <span>Stay Connected.</span>
            </h2>

            <p>
                Explore the VELKORAN safety ecosystem and discover
                the tools designed to support everyday safety.
            </p>

            <a href="sos.php" class="button button-primary">
                Explore Emergency SOS →
            </a>
        </div>

    </div>
</section>

</main>

<!-- FOOTER -->
<footer class="site-footer">
    <div class="container">

        <div class="footer-main">

            <div>
                <a href="index.php" class="logo">
                    VELKORAN<span>.</span>
                </a>

                <p>
                    An intelligent people-safety platform
                    built around connected technology.
                </p>
            </div>

            <div class="footer-links">
                <h3>Platform</h3>
                <a href="sos.php">Emergency SOS</a>
                <a href="nearby-safety.php">Nearby Safety</a>
                <a href="safe-ride.php">Safe Ride</a>
                <a href="live-map.php">Live Map</a>
            </div>

            <div class="footer-links">
                <h3>Explore</h3>
                <a href="guardian-ai.php">Guardian AI</a>
                <a href="fake-call.php">Fake Call</a>
                <a href="drone.php">Drone Safety</a>
                <a href="about.php">About Us</a>
            </div>

            <div class="footer-links">
                <h3>Account</h3>
                <a href="login.php">Login</a>
                <a href="register.php">Create Account</a>
                <a href="profile.php">My Profile</a>
                <a href="history.php">History</a>
            </div>

        </div>

        <div class="footer-bottom">
            <p>© <?php echo htmlspecialchars((string)$year, ENT_QUOTES, 'UTF-8'); ?> VELKORAN. All rights reserved.</p>
            <p>Innovating a safer tomorrow.</p>
        </div>

    </div>
</footer>

<script src="script.js"></script>

<script>
(() => {
    const toggle = document.getElementById("menuToggle");
    const nav = document.getElementById("mainNav");

    if (!toggle || !nav) return;

    toggle.addEventListener("click", () => {
        const expanded =
            toggle.getAttribute("aria-expanded") === "true";

        toggle.setAttribute("aria-expanded", String(!expanded));
        nav.classList.toggle("nav-open");
    });
})();
</script>

</body>
</html>
