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
<meta name="theme-color" content="#080808">
<meta name="description" content="VELKORAN - Connected people safety platform. Emergency alerts, GPS location and smart safety technology.">

<title>VELKORAN | Your Safety. Our Priority.</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Orbitron:wght@500;600;700;800&display=swap" rel="stylesheet">

<link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVIGATION -->
<header class="navbar">
    <div class="container nav-inner">

        <a href="index.php" class="logo">
            <span class="logo-icon">V</span>
            VELKORAN
        </a>

        <nav class="nav-links" id="navLinks">
            <a href="#home">HOME</a>
            <a href="#features">FEATURES</a>
            <a href="#emergency">EMERGENCY</a>
            <a href="#location">LIVE MAP</a>
            <a href="#drone">DRONE</a>
            <a href="#download">DOWNLOAD</a>
        </nav>

        <div class="nav-actions">
            <a href="login.php" class="nav-btn">LOGIN</a>
            <a href="register.php" class="nav-btn primary">GET STARTED</a>
            <button class="menu-toggle" id="menuToggle" aria-label="Open navigation">☰</button>
        </div>

    </div>
</header>

<main>

<!-- HERO SECTION -->
<section class="hero" id="home">
    <div class="container hero-grid">

        <div class="hero-content">

            <div class="hero-badge">
                <span class="live-dot"></span>
                CONNECTED PEOPLE SAFETY PLATFORM
            </div>

            <h1>
                YOUR SAFETY.
                <span class="gradient-text">OUR PRIORITY.</span>
            </h1>

            <p class="hero-copy">
                A smarter approach to personal safety. Send emergency alerts,
                share your location and connect with emergency support through
                one integrated safety platform.
            </p>

            <div class="hero-actions">
                <button class="btn btn-red" id="heroSOS">
                    🚨 ACTIVATE SOS
                </button>

                <a href="#features" class="btn btn-outline">
                    EXPLORE FEATURES ↗
                </a>
            </div>

            <p class="hero-note">
                Emergency support starts with quick communication.
                Always contact official emergency services when immediate
                assistance is needed.
            </p>

        </div>

        <!-- ANIMATED SOS -->
        <div class="sos-stage">

            <div class="orbit one"></div>
            <div class="orbit two"></div>
            <div class="orbit three"></div>
            <div class="sos-halo"></div>

            <button class="sos-button" id="mainSOS">
                <strong>SOS</strong>
                <span>EMERGENCY</span>
            </button>

            <div class="sos-caption">
                <b>ONE TAP.</b> START YOUR EMERGENCY ALERT.
            </div>

        </div>

    </div>
</section>

<!-- PLATFORM STATUS -->
<div class="status-strip">
    <div class="container status-grid">

        <div class="status-item">
            <div class="status-icon">⌖</div>
            <div>
                <strong>LOCATION SHARING</strong>
                <small>GPS-based location capture</small>
            </div>
        </div>

        <div class="status-item">
            <div class="status-icon">◉</div>
            <div>
                <strong>EMERGENCY ALERTS</strong>
                <small>Connected safety workflow</small>
            </div>
        </div>

        <div class="status-item">
            <div class="status-icon">✦</div>
            <div>
                <strong>SMART TECHNOLOGY</strong>
                <small>Integrated safety tools</small>
            </div>
        </div>

    </div>
</div>

<!-- FEATURES -->
<section id="features">
    <div class="container">

        <div class="section-tag">PLATFORM CAPABILITIES</div>

        <h2 class="section-title">
            Safety powered by
            <span class="gradient-text">technology.</span>
        </h2>

        <p class="section-desc">
            VELKORAN brings together essential safety tools in one connected
            platform, designed to make emergency communication simpler.
        </p>

        <div class="features-grid">

            <article class="feature-card reveal">
                <div class="feature-icon">🚨</div>
                <h3>Instant SOS Alert</h3>
                <p>
                    Initiate emergency alerts and prepare location details
                    for secure submission.
                </p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">📍</div>
                <h3>Live GPS Location</h3>
                <p>
                    Capture device coordinates and share location information
                    through the emergency workflow.
                </p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">📳</div>
                <h3>Shake SOS</h3>
                <p>
                    Motion-based emergency activation with a confirmation
                    step to reduce accidental alerts.
                </p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">🤖</div>
                <h3>AI Safety Assistant</h3>
                <p>
                    Access safety guidance and useful information through
                    the VELKORAN assistant.
                </p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">🗺️</div>
                <h3>Interactive Maps</h3>
                <p>
                    View captured coordinates and open your location
                    through map services.
                </p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">🚁</div>
                <h3>Drone Integration</h3>
                <p>
                    Explore aerial observation and GPS-based drone
                    safety technology.
                </p>
            </article>

        </div>
    </div>
</section>

<!-- EMERGENCY CONTACTS -->
<section class="emergency-section" id="emergency">
    <div class="container emergency-grid">

        <div>

            <div class="section-tag">IMPORTANT CONTACTS</div>

            <h2 class="section-title">
                Help should never be
                <span class="gradient-text">far away.</span>
            </h2>

            <p class="section-desc">
                Keep official emergency contact numbers accessible.
                For immediate danger, contact the appropriate emergency service.
            </p>

            <div class="emergency-list">

                <div class="emergency-row">
                    <div>
                        <span>National Emergency Number</span>
                        <small>Emergency response</small>
                    </div>
                    <a href="tel:112" class="call-link">112 ↗</a>
                </div>

                <div class="emergency-row">
                    <div>
                        <span>Ambulance</span>
                        <small>Medical emergency</small>
                    </div>
                    <a href="tel:108" class="call-link">108 ↗</a>
                </div>

                <div class="emergency-row">
                    <div>
                        <span>Police</span>
                        <small>Police assistance</small>
                    </div>
                    <a href="tel:100" class="call-link">100 ↗</a>
                </div>

                <div class="emergency-row">
                    <div>
                        <span>Fire and Rescue</span>
                        <small>Fire emergency</small>
                    </div>
                    <a href="tel:101" class="call-link">101 ↗</a>
                </div>

                <div class="emergency-row">
                    <div>
                        <span>Women Helpline</span>
                        <small>Women in distress</small>
                    </div>
                    <a href="tel:1091" class="call-link">1091 ↗</a>
                </div>

            </div>
        </div>

        <div class="emergency-side reveal">
            <div class="feature-icon">🛡️</div>

            <h3>Prepared for emergencies.</h3>

            <p>
                VELKORAN is designed to help users initiate safety alerts,
                share location information and access emergency resources.
                It does not replace official emergency services.
            </p>

            <a href="#location" class="btn btn-red">
                OPEN LOCATION TOOLS ↗
            </a>
        </div>

    </div>
</section>

<!-- LOCATION MAP -->
<section id="location">
    <div class="container">

        <div class="section-tag">LOCATION SERVICES</div>

        <h2 class="section-title">
            Know your
            <span class="gradient-text">location.</span>
        </h2>

        <p class="section-desc">
            Allow location access to capture your current coordinates.
        </p>

        <div class="map-box">

            <iframe
                id="mapFrame"
                title="VELKORAN location map"
                loading="lazy"
                src="https://www.openstreetmap.org/export/embed.html?bbox=76.8%2C8.0%2C80.4%2C13.5&layer=mapnik">
            </iframe>

            <div class="map-overlay">
                <b>LOCATION MAP</b>
                <br>
                <span id="mapStatus">
                    Waiting for location permission
                </span>
            </div>

        </div>

        <div class="map-actions">

            <button class="btn btn-red" id="getLocation">
                ⌖ GET MY LOCATION
            </button>

            <a
                href="https://www.openstreetmap.org"
                target="_blank"
                rel="noopener"
                class="btn btn-outline">
                OPEN MAP ↗
            </a>

        </div>

        <p class="section-desc" id="coordinates">
            Coordinates have not been captured.
        </p>

    </div>
</section>

<!-- HOW TO USE -->
<section id="how">
    <div class="container">

        <div class="section-tag">SIMPLE PROCESS</div>

        <h2 class="section-title">
            How <span class="gradient-text">VELKORAN</span> works.
        </h2>

        <p class="section-desc">
            A simple workflow designed to make emergency communication easier.
        </p>

        <div class="steps-grid">

            <article class="step-card reveal">
                <div class="step-no">01</div>
                <h3>Open VELKORAN</h3>
                <p>Access the platform and open the emergency interface.</p>
            </article>

            <article class="step-card reveal">
                <div class="step-no">02</div>
                <h3>Activate SOS</h3>
                <p>Confirm an emergency alert when you need assistance.</p>
            </article>

            <article class="step-card reveal">
                <div class="step-no">03</div>
                <h3>Share Location</h3>
                <p>Allow GPS access so your coordinates can be included.</p>
            </article>

            <article class="step-card reveal">
                <div class="step-no">04</div>
                <h3>Seek Assistance</h3>
                <p>Contact official emergency services and follow instructions.</p>
            </article>

        </div>
    </div>
</section>

<!-- DRONE -->
<section class="drone-section" id="drone">
    <div class="container drone-grid">

        <div class="drone-art reveal">
            <div class="drone-ring"></div>
            <div class="drone-symbol">🚁</div>
        </div>

        <div>

            <div class="section-tag">
                ADVANCED SAFETY TECHNOLOGY
            </div>

            <h2 class="section-title">
                Introducing the
                <span class="gradient-text">VELKORAN Drone.</span>
            </h2>

            <p class="section-desc">
                An integrated drone-assisted safety concept designed to
                extend situational awareness through aerial observation
                and GPS-based location information.
            </p>

            <div class="drone-points">

                <div class="drone-point">
                    <i>✦</i>
                    Aerial observation using an onboard camera.
                </div>

                <div class="drone-point">
                    <i>✦</i>
                    GPS coordinates for location awareness.
                </div>

                <div class="drone-point">
                    <i>✦</i>
                    Potential integration with the VELKORAN platform.
                </div>

                <div class="drone-point">
                    <i>✦</i>
                    An additional safety technology for emergency awareness.
                </div>

            </div>

        </div>
    </div>
</section>

<!-- APK DOWNLOAD -->
<section id="download">
    <div class="container">

        <div class="section-tag">MOBILE EXPERIENCE</div>

        <h2 class="section-title">
            Safety in your
            <span class="gradient-text">pocket.</span>
        </h2>

        <p class="section-desc">
            Access VELKORAN from your mobile device.
        </p>

        <div class="app-card reveal">

            <div>
                <h3>Download the VELKORAN APK</h3>

                <p>
                    Use the Android application to access the mobile
                    experience. Install APK files only from a trusted source.
                </p>
            </div>

            <a
                href="downloads/velkoran.apk"
                class="btn btn-red"
                download>
                ↓ DOWNLOAD APK
            </a>

        </div>
    </div>
</section>

</main>

<!-- FOOTER -->
<footer>
    <div class="container">

        <div class="footer-grid">

            <div class="footer-about">

                <a href="index.php" class="logo">
                    <span class="logo-icon">V</span>
                    VELKORAN
                </a>

                <p>
                    A connected people-safety platform built to make
                    emergency communication and location awareness
                    more accessible.
                </p>

            </div>

            <div class="footer-col">
                <h4>EXPLORE</h4>
                <a href="#features">Features</a>
                <a href="#location">Location Services</a>
                <a href="#drone">Drone Technology</a>
                <a href="#download">Download App</a>
            </div>

            <div class="footer-col">
                <h4>ACCOUNT</h4>
                <a href="login.php">Login</a>
                <a href="register.php">Create Account</a>
                <a href="#emergency">Emergency Contacts</a>
            </div>

        </div>

        <div class="footer-bottom">

            <span>
                © <?php echo date('Y'); ?> VELKORAN. All rights reserved.
            </span>

            <span>YOUR SAFETY. OUR PRIORITY.</span>

        </div>

    </div>
</footer>

<!-- FLOATING CHATBOT -->
<button
    class="chat-launch"
    id="chatLaunch"
    aria-label="Open safety assistant">
    ✦
</button>

<div class="chat-window" id="chatWindow">

    <div class="chat-head">
        <strong>✦ VELKORAN SAFETY ASSISTANT</strong>
        <button id="chatClose" aria-label="Close chatbot">×</button>
    </div>

    <div class="chat-messages" id="chatMessages">

        <div class="chat-msg">
            Hello! Welcome to VELKORAN. I can help you understand
            the safety platform. For an actual emergency, call 112.
        </div>

    </div>

    <form class="chat-form" id="chatForm">

        <input
            id="chatInput"
            placeholder="Ask something..."
            autocomplete="off"
            required>

        <button type="submit">➤</button>

    </form>

</div>

<!-- SOS CONFIRMATION -->
<div class="modal" id="sosModal">

    <div class="modal-card">

        <div class="modal-icon">🚨</div>

        <h2>Emergency SOS</h2>

        <p>
            Do you want to prepare an emergency alert?
            Your device may ask permission to access your location.
            For immediate danger, call 112.
        </p>

        <p id="locationMessage"></p>

        <div class="modal-buttons">

            <button class="modal-cancel" id="cancelSOS">
                CANCEL
            </button>

            <button class="modal-confirm" id="confirmSOS">
                CONFIRM SOS
            </button>

        </div>

    </div>

</div>

<!-- SOS SUBMISSION FORM -->
<form id="sosForm" action="sos.php" method="POST" hidden>

    <input
        type="hidden"
        name="csrf_token"
        value="<?php echo htmlspecialchars(
            $_SESSION['csrf_token'],
            ENT_QUOTES,
            'UTF-8'
        ); ?>">

    <input type="hidden" name="latitude" id="sosLatitude">
    <input type="hidden" name="longitude" id="sosLongitude">

    <input
        type="hidden"
        name="message"
        value="Emergency SOS alert from VELKORAN">

</form>

<script src="script.js" defer></script>

</body>
</html>
