
<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#080808">
<meta name="description" content="VELKORAN — A connected people-safety platform for emergency alerts, location sharing and rapid response.">
<title>VELKORAN | Your Safety. Our Priority.</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Orbitron:wght@500;600;700;800&display=swap" rel="stylesheet">

<style>
:root {
    --bg:#080808;
    --panel:#111113;
    --panel2:#171719;
    --red:#ff263f;
    --red2:#a9001c;
    --white:#fff;
    --muted:#a5a5ad;
    --line:rgba(255,255,255,.09);
    --glow:0 0 35px rgba(255,38,63,.28);
}
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth;scroll-padding-top:90px}
body{
    background:var(--bg);
    color:var(--white);
    font-family:Inter,sans-serif;
    overflow-x:hidden;
}
body::before{
    content:"";
    position:fixed;
    inset:0;
    pointer-events:none;
    z-index:-1;
    background:
      radial-gradient(ellipse at 15% 15%,rgba(255,25,55,.12),transparent 35%),
      radial-gradient(ellipse at 85% 65%,rgba(100,0,20,.12),transparent 40%);
}
a{color:inherit;text-decoration:none}
button{font:inherit;cursor:pointer}
.container{width:min(1180px,91%);margin:auto}
section{padding:100px 0}
.section-tag{
    display:inline-flex;align-items:center;gap:9px;
    color:#ff6879;font-size:12px;font-weight:800;
    letter-spacing:2px;text-transform:uppercase;
    margin-bottom:18px;
}
.section-tag::before{
    content:"";width:24px;height:2px;background:var(--red)
}
.section-title{
    font-size:clamp(32px,5vw,52px);
    line-height:1.12;font-weight:900;letter-spacing:-2px;
}
.section-desc{
    color:var(--muted);line-height:1.8;
    max-width:650px;margin-top:17px;font-size:15px;
}
.gradient-text{
    background:linear-gradient(90deg,#fff,#ff4059,#ff9ba8);
    -webkit-background-clip:text;background-clip:text;color:transparent;
}

/* NAVIGATION */
.navbar{
    height:78px;position:fixed;top:0;left:0;width:100%;
    z-index:1000;background:rgba(8,8,8,.82);
    backdrop-filter:blur(18px);border-bottom:1px solid var(--line);
}
.nav-inner{
    height:100%;display:flex;align-items:center;
    justify-content:space-between;
}
.logo{
    display:flex;align-items:center;gap:11px;
    font-family:Orbitron,sans-serif;font-size:21px;
    font-weight:800;letter-spacing:2px;
}
.logo-icon{
    width:38px;height:38px;border:1px solid var(--red);
    border-radius:11px;display:grid;place-items:center;
    color:var(--red);font-size:21px;
    box-shadow:0 0 18px rgba(255,38,63,.2);
}
.nav-links{display:flex;align-items:center;gap:28px}
.nav-links a{
    font-size:12px;color:#c9c9cf;font-weight:600;
    transition:.25s;
}
.nav-links a:hover{color:var(--red)}
.nav-actions{display:flex;gap:10px;align-items:center}
.nav-btn{
    border:1px solid var(--line);padding:11px 17px;
    border-radius:7px;font-size:12px;font-weight:700;
    background:transparent;color:white;transition:.3s;
}
.nav-btn.primary{background:var(--red);border-color:var(--red)}
.nav-btn:hover{transform:translateY(-2px);box-shadow:var(--glow)}
.menu-toggle{display:none;background:none;color:white;border:0;font-size:25px}

/* HERO */
.hero{
    min-height:780px;padding:155px 0 90px;
    display:flex;align-items:center;position:relative;overflow:hidden;
}
.hero-grid{
    display:grid;grid-template-columns:1.1fr .9fr;
    align-items:center;gap:45px;
}
.hero-badge{
    display:inline-flex;align-items:center;gap:10px;
    border:1px solid rgba(255,38,63,.3);
    padding:10px 15px;border-radius:30px;
    color:#ff7888;font-size:11px;letter-spacing:1px;
    background:rgba(255,38,63,.06);font-weight:700;
}
.live-dot{
    width:7px;height:7px;background:var(--red);
    border-radius:50%;box-shadow:0 0 12px var(--red);
    animation:blink 1.2s infinite;
}
.hero h1{
    font-size:clamp(43px,6.5vw,77px);
    font-weight:900;letter-spacing:-4px;
    line-height:1.04;margin-top:27px;
}
.hero h1 span{display:block}
.hero-copy{
    color:#aaaab2;line-height:1.9;font-size:15px;
    max-width:520px;margin-top:24px;
}
.hero-actions{display:flex;gap:14px;flex-wrap:wrap;margin-top:32px}
.btn{
    display:inline-flex;align-items:center;justify-content:center;
    gap:10px;padding:15px 22px;border-radius:8px;
    font-size:13px;font-weight:800;border:1px solid transparent;
    transition:.3s;
}
.btn-red{background:var(--red);color:white;box-shadow:0 8px 28px rgba(255,38,63,.2)}
.btn-outline{border-color:rgba(255,255,255,.2);color:white;background:transparent}
.btn:hover{transform:translateY(-4px);box-shadow:var(--glow)}
.hero-note{margin-top:25px;color:#777;font-size:11px;line-height:1.7}

/* SOS VISUAL */
.sos-stage{
    min-height:480px;display:grid;place-items:center;
    position:relative;
}
.orbit{
    position:absolute;border:1px solid rgba(255,38,63,.16);
    border-radius:50%;animation:rotate 24s linear infinite;
}
.orbit.one{width:430px;height:430px}
.orbit.two{width:340px;height:340px;animation-direction:reverse}
.orbit.three{width:255px;height:255px}
.orbit::after{
    content:"";position:absolute;width:8px;height:8px;
    border-radius:50%;background:#ff4b60;top:13%;
    left:18%;box-shadow:0 0 15px var(--red);
}
.sos-halo{
    position:absolute;width:250px;height:250px;
    border-radius:50%;background:rgba(255,0,35,.09);
    filter:blur(25px);animation:halo 2s infinite;
}
.sos-button{
    position:relative;z-index:2;width:205px;height:205px;
    border-radius:50%;border:2px solid #ff5368;
    color:white;background:radial-gradient(circle at 35% 25%,#ff596b,#d90028 55%,#790016);
    box-shadow:0 0 25px rgba(255,38,63,.5),inset 0 0 25px rgba(255,255,255,.16);
    display:flex;flex-direction:column;align-items:center;justify-content:center;
    animation:sosPulse 2s infinite;
}
.sos-button strong{font-size:48px;font-weight:900;letter-spacing:2px}
.sos-button span{font-size:10px;letter-spacing:3px;font-weight:800;margin-top:5px}
.sos-caption{
    position:absolute;bottom:0;text-align:center;
    font-size:11px;color:#aaa;letter-spacing:1px;
}
.sos-caption b{color:#ff6375}

/* STATUS STRIP */
.status-strip{
    border-top:1px solid var(--line);border-bottom:1px solid var(--line);
    background:rgba(255,255,255,.018);padding:22px 0;
}
.status-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}
.status-item{display:flex;align-items:center;justify-content:center;gap:12px}
.status-icon{
    width:38px;height:38px;border-radius:10px;
    display:grid;place-items:center;background:rgba(255,38,63,.1);
    color:#ff6375;font-size:17px;
}
.status-item strong{font-size:12px;display:block}
.status-item small{font-size:10px;color:#888;display:block;margin-top:5px}

/* FEATURE CARDS */
.features-grid{
    display:grid;grid-template-columns:repeat(3,1fr);
    gap:17px;margin-top:45px;
}
.feature-card{
    padding:29px;background:linear-gradient(145deg,#151517,#0e0e10);
    border:1px solid var(--line);border-radius:14px;
    min-height:220px;transition:.35s;position:relative;overflow:hidden;
}
.feature-card::after{
    content:"";position:absolute;width:120px;height:120px;
    background:rgba(255,38,63,.08);filter:blur(35px);
    right:-50px;bottom:-50px;transition:.35s;
}
.feature-card:hover{
    transform:translateY(-8px);border-color:rgba(255,38,63,.5);
    box-shadow:0 15px 45px rgba(0,0,0,.3);
}
.feature-card:hover::after{background:rgba(255,38,63,.2)}
.feature-icon{
    width:48px;height:48px;border-radius:12px;
    background:rgba(255,38,63,.1);color:#ff5269;
    display:grid;place-items:center;font-size:22px;
    margin-bottom:24px;
}
.feature-card h3{font-size:17px;margin-bottom:11px}
.feature-card p{font-size:12px;color:#999;line-height:1.8}

/* EMERGENCY PANEL */
.emergency-section{background:#0d0d0f}
.emergency-grid{
    display:grid;grid-template-columns:1fr 1fr;
    gap:45px;align-items:center;
}
.emergency-list{display:grid;gap:12px;margin-top:28px}
.emergency-row{
    display:flex;justify-content:space-between;align-items:center;
    padding:18px 20px;background:#151517;
    border:1px solid var(--line);border-radius:10px;
}
.emergency-row span{font-size:13px;font-weight:700}
.emergency-row small{display:block;color:#888;font-size:10px;margin-top:5px}
.call-link{color:#ff6477;font-weight:900;font-size:17px}
.emergency-side{
    padding:35px;border-radius:18px;
    border:1px solid rgba(255,38,63,.2);
    background:radial-gradient(circle at top right,rgba(255,38,63,.13),transparent 55%),#141416;
}
.emergency-side h3{font-size:23px;margin-bottom:15px}
.emergency-side p{color:#999;font-size:13px;line-height:1.8}
.emergency-side .btn{margin-top:24px}

/* MAP */
.map-box{
    height:390px;border-radius:16px;overflow:hidden;
    border:1px solid var(--line);background:#141416;
    margin-top:38px;position:relative;
}
.map-box iframe{width:100%;height:100%;border:0;filter:grayscale(.8) invert(.9) contrast(.85)}
.map-overlay{
    position:absolute;top:15px;left:15px;
    background:rgba(8,8,8,.9);border:1px solid var(--line);
    padding:13px 16px;border-radius:9px;font-size:11px;
    backdrop-filter:blur(10px);
}
.map-overlay b{color:#ff6578}
.map-actions{display:flex;gap:12px;flex-wrap:wrap;margin-top:18px}

/* HOW IT WORKS */
.steps-grid{
    display:grid;grid-template-columns:repeat(4,1fr);
    gap:15px;margin-top:42px;
}
.step-card{
    padding:25px;border:1px solid var(--line);
    border-radius:12px;background:#121214;
}
.step-no{
    font-family:Orbitron,sans-serif;font-size:28px;
    color:var(--red);font-weight:800;margin-bottom:25px;
}
.step-card h3{font-size:14px;margin-bottom:10px}
.step-card p{color:#92929a;font-size:11px;line-height:1.8}

/* DRONE */
.drone-section{
    background:linear-gradient(110deg,#110b0d,#0a0a0b 60%);
    border-top:1px solid rgba(255,38,63,.12);
    border-bottom:1px solid rgba(255,38,63,.12);
}
.drone-grid{
    display:grid;grid-template-columns:1fr 1fr;
    align-items:center;gap:45px;
}
.drone-art{
    min-height:340px;border:1px solid rgba(255,38,63,.2);
    border-radius:18px;display:grid;place-items:center;
    background:radial-gradient(circle,rgba(255,38,63,.16),transparent 65%);
    position:relative;overflow:hidden;
}
.drone-art .drone-symbol{
    font-size:100px;filter:drop-shadow(0 0 25px rgba(255,38,63,.6));
    animation:float 4s ease-in-out infinite;
}
.drone-ring{
    position:absolute;width:250px;height:250px;
    border:1px dashed rgba(255,80,100,.4);border-radius:50%;
    animation:rotate 20s linear infinite;
}
.drone-points{display:grid;gap:14px;margin-top:25px}
.drone-point{display:flex;gap:12px;color:#ccc;font-size:12px;line-height:1.7}
.drone-point i{color:#ff5269;font-style:normal}

/* APP */
.app-card{
    border:1px solid rgba(255,38,63,.25);
    background:linear-gradient(120deg,#191012,#111113 70%);
    padding:50px;border-radius:18px;
    display:flex;align-items:center;justify-content:space-between;
    gap:30px;margin-top:40px;
}
.app-card h3{font-size:26px;margin-bottom:12px}
.app-card p{font-size:12px;color:#aaa;line-height:1.8;max-width:540px}

/* FOOTER */
footer{padding:55px 0 25px;background:#070707;border-top:1px solid var(--line)}
.footer-grid{
    display:grid;grid-template-columns:1.5fr 1fr 1fr;
    gap:40px;padding-bottom:35px;
}
.footer-about p{font-size:12px;color:#888;line-height:1.8;margin-top:18px;max-width:360px}
.footer-col h4{font-size:12px;margin-bottom:18px}
.footer-col a{display:block;font-size:11px;color:#92929a;margin:12px 0}
.footer-col a:hover{color:var(--red)}
.footer-bottom{
    border-top:1px solid var(--line);padding-top:22px;
    display:flex;justify-content:space-between;
    color:#777;font-size:10px;gap:15px;flex-wrap:wrap;
}

/* CHATBOT */
.chat-launch{
    position:fixed;bottom:25px;left:25px;z-index:1200;
    width:57px;height:57px;border-radius:50%;
    border:1px solid #ff697b;background:var(--red);
    color:white;font-size:23px;box-shadow:0 0 25px rgba(255,38,63,.35);
    transition:.3s;
}
.chat-launch:hover{transform:scale(1.08)}
.chat-window{
    position:fixed;bottom:95px;left:25px;width:min(340px,calc(100vw - 50px));
    height:420px;background:#131315;border:1px solid rgba(255,38,63,.35);
    border-radius:15px;z-index:1200;display:none;overflow:hidden;
    box-shadow:0 20px 70px #000;
}
.chat-window.open{display:flex;flex-direction:column;animation:pop .25s ease}
.chat-head{
    padding:17px;background:#211014;border-bottom:1px solid var(--line);
    display:flex;justify-content:space-between;align-items:center;
}
.chat-head strong{font-size:13px}
.chat-head button{background:none;color:white;border:0;font-size:20px}
.chat-messages{padding:15px;flex:1;overflow-y:auto;display:flex;flex-direction:column;gap:12px}
.chat-msg{
    max-width:90%;padding:11px 13px;border-radius:10px;
    font-size:11px;line-height:1.7;background:#242427;color:#ddd;
}
.chat-msg.user{align-self:flex-end;background:#6e1524}
.chat-form{display:flex;padding:12px;border-top:1px solid var(--line);gap:8px}
.chat-form input{
    flex:1;min-width:0;background:#222226;border:1px solid var(--line);
    border-radius:7px;padding:11px;color:white;outline:none;font-size:11px;
}
.chat-form button{border:0;background:var(--red);color:white;border-radius:7px;padding:0 14px}

/* SOS MODAL */
.modal{
    display:none;position:fixed;inset:0;z-index:2000;
    background:rgba(0,0,0,.84);backdrop-filter:blur(9px);
    align-items:center;justify-content:center;padding:20px;
}
.modal.show{display:flex}
.modal-card{
    width:min(440px,100%);padding:32px;border-radius:17px;
    background:#171719;border:1px solid rgba(255,38,63,.5);
    box-shadow:0 0 60px rgba(255,38,63,.15);text-align:center;
    animation:pop .25s ease;
}
.modal-icon{font-size:38px;color:#ff5269;margin-bottom:15px}
.modal-card h2{font-size:24px;margin-bottom:12px}
.modal-card p{font-size:12px;color:#aaa;line-height:1.8}
.modal-buttons{display:flex;gap:10px;margin-top:25px}
.modal-buttons button{flex:1}
.modal-cancel{
    border:1px solid var(--line);background:transparent;
    color:white;border-radius:8px;padding:14px;font-weight:700;
}
.modal-confirm{
    border:0;background:var(--red);color:white;
    border-radius:8px;padding:14px;font-weight:800;
}
#locationMessage{font-size:11px;color:#ff8997;margin-top:15px}

/* ANIMATIONS */
@keyframes blink{50%{opacity:.25}}
@keyframes rotate{to{transform:rotate(360deg)}}
@keyframes halo{50%{transform:scale(1.2);opacity:.5}}
@keyframes sosPulse{
    0%,100%{box-shadow:0 0 25px rgba(255,38,63,.45),0 0 0 0 rgba(255,38,63,.25)}
    50%{box-shadow:0 0 45px rgba(255,38,63,.75),0 0 0 18px rgba(255,38,63,0)}
}
@keyframes float{50%{transform:translateY(-16px) rotate(3deg)}}
@keyframes pop{from{opacity:0;transform:translateY(12px) scale(.97)}to{opacity:1;transform:none}}
.reveal{opacity:0;transform:translateY(28px);transition:opacity .7s,transform .7s}
.reveal.visible{opacity:1;transform:none}

/* MOBILE */
@media(max-width:850px){
    .nav-links{
        display:none;position:absolute;top:78px;left:0;width:100%;
        background:#101012;padding:25px;flex-direction:column;
        border-bottom:1px solid var(--line);gap:22px;
    }
    .nav-links.open{display:flex}
    .menu-toggle{display:block}
    .nav-actions .nav-btn{display:none}
    .hero-grid,.emergency-grid,.drone-grid{grid-template-columns:1fr}
    .hero{text-align:center;padding-top:130px}
    .hero-copy{margin-left:auto;margin-right:auto}
    .hero-actions{justify-content:center}
    .sos-stage{min-height:440px}
    .features-grid{grid-template-columns:repeat(2,1fr)}
    .steps-grid{grid-template-columns:repeat(2,1fr)}
    .app-card{flex-direction:column;align-items:flex-start;padding:32px}
    .footer-grid{grid-template-columns:1fr 1fr}
}
@media(max-width:520px){
    section{padding:75px 0}
    .hero h1{letter-spacing:-2px}
    .features-grid,.steps-grid,.status-grid,.footer-grid{grid-template-columns:1fr}
    .status-item{justify-content:flex-start}
    .sos-stage{min-height:390px}
    .orbit.one{width:330px;height:330px}
    .orbit.two{width:275px;height:275px}
    .orbit.three{width:220px;height:220px}
    .sos-button{width:175px;height:175px}
    .sos-button strong{font-size:40px}
    .emergency-row{padding:15px}
    .app-card h3{font-size:22px}
    .footer-bottom{flex-direction:column}
}
@media(prefers-reduced-motion:reduce){
    *,*::before,*::after{animation-duration:.01ms!important;animation-iteration-count:1!important;scroll-behavior:auto!important;transition-duration:.01ms!important}
}
</style>
</head>

<body>

<header class="navbar">
    <div class="container nav-inner">
        <a href="#home" class="logo">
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
            <button class="menu-toggle" id="menuToggle" aria-label="Open menu">☰</button>
        </div>
    </div>
</header>

<main>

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
                <button class="btn btn-red" id="heroSOS">🚨 ACTIVATE SOS</button>
                <a href="#features" class="btn btn-outline">EXPLORE FEATURES ↗</a>
            </div>

            <p class="hero-note">
                Emergency support starts with quick communication.
                Always contact official emergency services when immediate
                assistance is needed.
            </p>
        </div>

        <div class="sos-stage">
            <div class="orbit one"></div>
            <div class="orbit two"></div>
            <div class="orbit three"></div>
            <div class="sos-halo"></div>

            <button class="sos-button" id="mainSOS" aria-label="Open SOS emergency confirmation">
                <strong>SOS</strong>
                <span>EMERGENCY</span>
            </button>

            <div class="sos-caption">
                <b>ONE TAP.</b> START YOUR EMERGENCY ALERT.
            </div>
        </div>
    </div>
</section>

<div class="status-strip">
    <div class="container status-grid">
        <div class="status-item">
            <div class="status-icon">⌖</div>
            <div><strong>LOCATION SHARING</strong><small>GPS-based location capture</small></div>
        </div>
        <div class="status-item">
            <div class="status-icon">◉</div>
            <div><strong>EMERGENCY ALERTS</strong><small>Connected safety workflow</small></div>
        </div>
        <div class="status-item">
            <div class="status-icon">✦</div>
            <div><strong>SMART TECHNOLOGY</strong><small>Integrated safety tools</small></div>
        </div>
    </div>
</div>

<section id="features">
    <div class="container">
        <div class="section-tag">PLATFORM CAPABILITIES</div>
        <h2 class="section-title">Safety powered by <span class="gradient-text">technology.</span></h2>
        <p class="section-desc">
            VELKORAN brings together essential safety tools in one connected
            platform, designed to make emergency communication simpler.
        </p>

        <div class="features-grid">
            <article class="feature-card reveal">
                <div class="feature-icon">🚨</div>
                <h3>Instant SOS Alert</h3>
                <p>Initiate an emergency alert through the SOS interface and prepare location details for secure submission.</p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">📍</div>
                <h3>Live GPS Location</h3>
                <p>Use device location permission to identify coordinates and open the location on a map.</p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">📳</div>
                <h3>Shake SOS</h3>
                <p>Enable motion-based emergency activation with a confirmation step to reduce accidental alerts.</p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">🤖</div>
                <h3>Safety Assistant</h3>
                <p>Access quick guidance about using the platform and finding important emergency resources.</p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">🗺️</div>
                <h3>Interactive Maps</h3>
                <p>View a map and open your captured coordinates in an external navigation service.</p>
            </article>

            <article class="feature-card reveal">
                <div class="feature-icon">🚁</div>
                <h3>Safety Drone Integration</h3>
                <p>Explore the drone-assisted safety concept for aerial observation and location-based support.</p>
            </article>
        </div>
    </div>
</section>

<section class="emergency-section" id="emergency">
    <div class="container emergency-grid">
        <div>
            <div class="section-tag">IMPORTANT CONTACTS</div>
            <h2 class="section-title">Help should never be <span class="gradient-text">far away.</span></h2>
            <p class="section-desc">
                Keep official emergency contact numbers accessible.
                If you are in immediate danger, call the appropriate emergency service.
            </p>

            <div class="emergency-list">
                <div class="emergency-row">
                    <div><span>National Emergency Number</span><small>Emergency response</small></div>
                    <a class="call-link" href="tel:112">112 ↗</a>
                </div>
                <div class="emergency-row">
                    <div><span>Ambulance</span><small>Medical emergency</small></div>
                    <a class="call-link" href="tel:108">108 ↗</a>
                </div>
                <div class="emergency-row">
                    <div><span>Police</span><small>Police assistance</small></div>
                    <a class="call-link" href="tel:100">100 ↗</a>
                </div>
                <div class="emergency-row">
                    <div><span>Fire and Rescue</span><small>Fire emergency</small></div>
                    <a class="call-link" href="tel:101">101 ↗</a>
                </div>
                <div class="emergency-row">
                    <div><span>Women Helpline</span><small>Women in distress</small></div>
                    <a class="call-link" href="tel:1091">1091 ↗</a>
                </div>
            </div>
        </div>

        <div class="emergency-side reveal">
            <div class="feature-icon">🛡️</div>
            <h3>Prepared for emergencies.</h3>
            <p>
                VELKORAN is designed to help users initiate safety alerts,
                share location information and access emergency resources.
                It does not replace police, ambulance or other official services.
            </p>
            <a href="#location" class="btn btn-red">OPEN LOCATION TOOLS ↗</a>
        </div>
    </div>
</section>

<section id="location">
    <div class="container">
        <div class="section-tag">LOCATION SERVICES</div>
        <h2 class="section-title">Know your <span class="gradient-text">location.</span></h2>
        <p class="section-desc">
            Allow location access to capture your current coordinates.
            You can then open the location in a map service.
        </p>

        <div class="map-box">
            <iframe id="mapFrame"
                title="Location map"
                loading="lazy"
                src="https://www.openstreetmap.org/export/embed.html?bbox=76.8%2C8.0%2C80.4%2C13.5&layer=mapnik">
            </iframe>
            <div class="map-overlay">
                <b>LOCATION MAP</b><br>
                <span id="mapStatus">Waiting for location permission</span>
            </div>
        </div>

        <div class="map-actions">
            <button class="btn btn-red" id="getLocation">⌖ GET MY LOCATION</button>
            <a href="https://www.openstreetmap.org" target="_blank" rel="noopener" class="btn btn-outline">OPEN MAP ↗</a>
        </div>
        <p class="section-desc" id="coordinates">Coordinates have not been captured.</p>
    </div>
</section>

<section id="how">
    <div class="container">
        <div class="section-tag">SIMPLE PROCESS</div>
        <h2 class="section-title">How <span class="gradient-text">VELKORAN</span> works.</h2>
        <p class="section-desc">A simple workflow designed to make emergency communication easier.</p>

        <div class="steps-grid">
            <article class="step-card reveal">
                <div class="step-no">01</div>
                <h3>Open VELKORAN</h3>
                <p>Access the platform from your device and open the emergency interface.</p>
            </article>
            <article class="step-card reveal">
                <div class="step-no">02</div>
                <h3>Activate SOS</h3>
                <p>Confirm an emergency alert when you need to request assistance.</p>
            </article>
            <article class="step-card reveal">
                <div class="step-no">03</div>
                <h3>Share Location</h3>
                <p>Allow GPS access so your coordinates can be included with the alert.</p>
            </article>
            <article class="step-card reveal">
                <div class="step-no">04</div>
                <h3>Seek Assistance</h3>
                <p>Contact official emergency services and follow their instructions.</p>
            </article>
        </div>
    </div>
</section>

<section class="drone-section" id="drone">
    <div class="container drone-grid">
        <div class="drone-art reveal">
            <div class="drone-ring"></div>
            <div class="drone-symbol">🚁</div>
        </div>

        <div>
            <div class="section-tag">ADVANCED SAFETY TECHNOLOGY</div>
            <h2 class="section-title">Introducing the <span class="gradient-text">VELKORAN Drone.</span></h2>
            <p class="section-desc">
                An integrated drone-assisted safety concept designed to extend
                situational awareness through aerial observation and GPS-based
                location information.
            </p>

            <div class="drone-points">
                <div class="drone-point"><i>✦</i> Aerial observation using an onboard camera.</div>
                <div class="drone-point"><i>✦</i> GPS coordinates for location awareness.</div>
                <div class="drone-point"><i>✦</i> Potential integration with the VELKORAN platform.</div>
                <div class="drone-point"><i>✦</i> Designed as an additional safety technology, not a replacement for emergency responders.</div>
            </div>
        </div>
    </div>
</section>

<section id="download">
    <div class="container">
        <div class="section-tag">MOBILE EXPERIENCE</div>
        <h2 class="section-title">Safety in your <span class="gradient-text">pocket.</span></h2>
        <p class="section-desc">
            Access VELKORAN from your mobile device.
        </p>

        <div class="app-card reveal">
            <div>
                <h3>Download the VELKORAN APK</h3>
                <p>
                    Use the Android application to access the mobile experience.
                    Only install an APK obtained from a trusted, official source.
                </p>
            </div>
            <!-- Replace this URL with your actual APK file URL -->
            <a href="downloads/velkoran.apk" class="btn btn-red" download>
                ↓ DOWNLOAD APK
            </a>
        </div>
    </div>
</section>

</main>

<footer>
    <div class="container">
        <div class="footer-grid">
            <div class="footer-about">
                <a href="#home" class="logo"><span class="logo-icon">V</span> VELKORAN</a>
                <p>
                    A connected people-safety platform built to make emergency
                    communication and location awareness more accessible.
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
            <span>© <?php echo date('Y'); ?> VELKORAN. All rights reserved.</span>
            <span>YOUR SAFETY. OUR PRIORITY.</span>
        </div>
    </div>
</footer>

<!-- FLOATING CHATBOT -->
<button class="chat-launch" id="chatLaunch" aria-label="Open safety assistant">✦</button>

<div class="chat-window" id="chatWindow">
    <div class="chat-head">
        <strong>✦ VELKORAN SAFETY ASSISTANT</strong>
        <button id="chatClose" aria-label="Close chatbot">×</button>
    </div>
    <div class="chat-messages" id="chatMessages">
        <div class="chat-msg">
            Hello! I'm the VELKORAN website assistant. I can help you understand the platform. For an actual emergency, call 112.
        </div>
    </div>
    <form class="chat-form" id="chatForm">
        <input id="chatInput" placeholder="Ask something..." autocomplete="off" required>
        <button type="submit">➤</button>
    </form>
</div>

<!-- SOS CONFIRMATION -->
<div class="modal" id="sosModal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-card">
        <div class="modal-icon">🚨</div>
        <h2 id="modalTitle">Emergency SOS</h2>
        <p>
            Do you want to prepare an emergency alert?
            Your device may ask permission to access your current location.
            For immediate danger, call 112.
        </p>
        <p id="locationMessage"></p>
        <div class="modal-buttons">
            <button class="modal-cancel" id="cancelSOS">CANCEL</button>
            <button class="modal-confirm" id="confirmSOS">CONFIRM SOS</button>
        </div>
    </div>
</div>

<!-- Hidden form will connect to the PHP SOS endpoint in a later build step -->
<form id="sosForm" action="sos.php" method="POST" hidden>
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8'); ?>">
    <input type="hidden" name="latitude" id="sosLatitude">
    <input type="hidden" name="longitude" id="sosLongitude">
    <input type="hidden" name="message" value="Emergency SOS alert initiated from VELKORAN homepage">
</form>

<script>
"use strict";

/* MOBILE MENU */
const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

menuToggle.addEventListener("click", () => {
    navLinks.classList.toggle("open");
});

navLinks.querySelectorAll("a").forEach(link => {
    link.addEventListener("click", () => navLinks.classList.remove("open"));
});

/* SCROLL REVEAL */
const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add("visible");
            revealObserver.unobserve(entry.target);
        }
    });
}, {threshold: 0.12});

document.querySelectorAll(".reveal").forEach(el => revealObserver.observe(el));

/* LOCATION */
let currentLatitude = null;
let currentLongitude = null;

function getCurrentLocation(success, failure) {
    if (!navigator.geolocation) {
        failure("Your browser does not support GPS location.");
        return;
    }

    navigator.geolocation.getCurrentPosition(
        position => {
            currentLatitude = position.coords.latitude;
            currentLongitude = position.coords.longitude;

            document.getElementById("coordinates").textContent =
                "Latitude: " + currentLatitude.toFixed(6) +
                " | Longitude: " + currentLongitude.toFixed(6);

            document.getElementById("mapStatus").textContent =
                "GPS coordinates captured";

            document.getElementById("mapFrame").src =
                "https://www.openstreetmap.org/export/embed.html?marker=" +
                currentLatitude + "%2C" + currentLongitude +
                "&zoom=16";

            success();
        },
        error => {
            let message = "Unable to access location.";
            if (error.code === 1) message = "Location permission was denied.";
            if (error.code === 2) message = "Your location is unavailable.";
            if (error.code === 3) message = "Location request timed out.";
            failure(message);
        },
        {enableHighAccuracy:true, timeout:15000, maximumAge:0}
    );
}

document.getElementById("getLocation").addEventListener("click", () => {
    document.getElementById("mapStatus").textContent = "Requesting GPS...";
    getCurrentLocation(
        () => {},
        error => document.getElementById("mapStatus").textContent = error
    );
});

/* SOS CONFIRMATION */
const sosModal = document.getElementById("sosModal");
const locationMessage = document.getElementById("locationMessage");

function openSOS() {
    locationMessage.textContent = "";
    sosModal.classList.add("show");
}

function closeSOS() {
    sosModal.classList.remove("show");
}

document.getElementById("mainSOS").addEventListener("click", openSOS);
document.getElementById("heroSOS").addEventListener("click", openSOS);
document.getElementById("cancelSOS").addEventListener("click", closeSOS);

document.getElementById("confirmSOS").addEventListener("click", () => {
    const confirmButton = document.getElementById("confirmSOS");
    confirmButton.disabled = true;
    confirmButton.textContent = "GETTING LOCATION...";
    locationMessage.textContent = "Requesting GPS permission...";

    getCurrentLocation(
        () => {
            document.getElementById("sosLatitude").value = currentLatitude;
            document.getElementById("sosLongitude").value = currentLongitude;
            locationMessage.textContent = "Location captured. Preparing alert...";

            // The SOS backend will be implemented in the next build step.
            document.getElementById("sosForm").submit();
        },
        error => {
            locationMessage.textContent = error + " You can still call 112 directly.";
            confirmButton.disabled = false;
            confirmButton.textContent = "RETRY LOCATION";
        }
    );
});

/* SHAKE SOS */
let lastShakeTime = 0;
let lastMotion = {x:0, y:0, z:0};
let shakeEnabled = false;

function handleMotion(event) {
    if (!shakeEnabled) return;

    const a = event.accelerationIncludingGravity;
    if (!a) return;

    const difference =
        Math.abs((a.x || 0) - lastShake.x) +
        Math.abs((a.y || 0) - lastShake.y) +
        Math.abs((a.z || 0) - lastShake.z);

    lastShake = {x:a.x || 0, y:a.y || 0, z:a.z || 0};

    const now = Date.now();
    if (difference > 28 && now - lastShakeTime > 4000) {
        lastShakeTime = now;
        openSOS();
    }
}

let lastShake = {x:0,y:0,z:0};

async function enableShakeSOS() {
    if (typeof DeviceMotionEvent === "undefined") {
        alert("Motion detection is not supported by this device.");
        return;
    }

    if (typeof DeviceMotionEvent.requestPermission === "function") {
        try {
            const permission = await DeviceMotionEvent.requestPermission();
            if (permission !== "granted") {
                alert("Motion permission was not granted.");
                return;
            }
        } catch (error) {
            alert("Unable to request motion permission.");
            return;
        }
    }

    shakeEnabled = true;
    window.addEventListener("devicemotion", handleMotion);
    alert("Shake SOS is enabled for this session. Shake your device to open SOS confirmation.");
}

/* Chatbot: basic built-in FAQ, not an AI-connected service */
const chatLaunch = document.getElementById("chatLaunch");
const chatWindow = document.getElementById("chatWindow");
const chatClose = document.getElementById("chatClose");
const chatMessages = document.getElementById("chatMessages");

chatLaunch.addEventListener("click", () => chatWindow.classList.toggle("open"));
chatClose.addEventListener("click", () => chatWindow.classList.remove("open"));

function addChatMessage(message, type) {
    const div = document.createElement("div");
    div.className = "chat-msg " + (type || "");
    div.textContent = message;
    chatMessages.appendChild(div);
    chatMessages.scrollTop = chatMessages.scrollHeight;
}

function getBotReply(message) {
    const q = message.toLowerCase();

    if (q.includes("sos") || q.includes("emergency")) {
        return "Use the SOS button and confirm the alert. For immediate emergency assistance in India, call 112.";
    }
    if (q.includes("location") || q.includes("gps") || q.includes("map")) {
        return "Open the Live Map section and select Get My Location. Your browser will request location permission.";
    }
    if (q.includes("drone")) {
        return "The VELKORAN drone concept includes aerial observation and GPS-based location awareness.";
    }
    if (q.includes("apk") || q.includes("download")) {
        return "Visit the Download section to access the Android application link.";
    }
    if (q.includes("shake")) {
        return "Shake SOS uses device motion permission. It must be enabled from a supported mobile browser. A confirmation is shown before an alert.";
    }
    if (q.includes("help") || q.includes("contact")) {
        return "For national emergency assistance in India, call 112. You can also find other contact numbers in the Emergency section.";
    }
    return "I can help with SOS, GPS location, maps, shake SOS, drone features and APK downloads. What would you like to know?";
}

document.getElementById("chatForm").addEventListener("submit", event => {
    event.preventDefault();
    const input = document.getElementById("chatInput");
    const message = input.value.trim();
    if (!message) return;

    addChatMessage(message, "user");
    input.value = "";

    setTimeout(() => addChatMessage(getBotReply(message), ""), 350);
});

/* ESCAPE KEY */
document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        closeSOS();
        chatWindow.classList.remove("open");
        navLinks.classList.remove("open");
    }
});

/*
 * SHAKE SOS ACTIVATION:
 * Call enableShakeSOS() from a user-initiated mobile control after
 * the user explicitly chooses to enable it.
 * A dedicated settings control will be added in a later step.
 */
</script>

</body>
</html>
