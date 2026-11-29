
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap');

/* =====================================
   VELKORAN — GLOBAL DESIGN SYSTEM
===================================== */

:root {
    --dark: #274245;
    --dark-deep: #192f31;
    --dark-light: #345457;
    --cream: #DFD6AE;
    --cream-light: #F5F0DD;
    --white: #FFFFFF;
    --muted: #B9C6C0;
    --glass: rgba(255,255,255,.055);
    --glass-border: rgba(223,214,174,.19);
    --gold: #C9B77D;
    --danger: #C94C43;
    --radius: 22px;
    --transition: .3s ease;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 90px;
}

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--dark);
    color: var(--cream-light);
    overflow-x: hidden;
    line-height: 1.6;
}

a {
    color: inherit;
    text-decoration: none;
}

button,
input,
textarea {
    font: inherit;
}

button {
    cursor: pointer;
}

img {
    display: block;
    max-width: 100%;
}

.container {
    width: min(1180px, 90%);
    margin: auto;
}

::selection {
    background: var(--cream);
    color: var(--dark);
}

/* =====================================
   HEADER / NAVIGATION
===================================== */

.site-header {
    width: 100%;
    position: sticky;
    top: 0;
    z-index: 1000;
    background: rgba(27,47,49,.88);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid rgba(223,214,174,.12);
    transition: background var(--transition);
}

.site-header .container {
    min-height: 82px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 25px;
}

.logo {
    font-family: 'Manrope', sans-serif;
    font-size: 1.65rem;
    font-weight: 800;
    letter-spacing: 2px;
    color: var(--cream-light);
    white-space: nowrap;
}

.logo span {
    color: var(--gold);
}

.site-header nav {
    display: flex;
    align-items: center;
    gap: 23px;
}

.site-header nav a {
    color: rgba(245,240,221,.78);
    font-size: .88rem;
    font-weight: 600;
    transition: color var(--transition);
    white-space: nowrap;
}

.site-header nav a:hover,
.site-header nav a[aria-current="page"] {
    color: var(--cream);
}

.menu-toggle {
    display: none;
    color: var(--cream);
    background: transparent;
    border: 1px solid var(--glass-border);
    border-radius: 10px;
    padding: 8px 12px;
    font-size: 1.3rem;
}

/* =====================================
   BUTTONS
===================================== */

.button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 14px 24px;
    border-radius: 50px;
    font-size: .9rem;
    font-weight: 700;
    transition: transform var(--transition),
                background var(--transition),
                color var(--transition),
                box-shadow var(--transition);
}

.button:hover {
    transform: translateY(-4px);
}

.button-primary {
    background: var(--cream);
    color: var(--dark-deep);
    box-shadow: 0 10px 30px rgba(223,214,174,.12);
}

.button-primary:hover {
    background: var(--cream-light);
    box-shadow: 0 12px 35px rgba(223,214,174,.22);
}

.button-secondary {
    border: 1px solid var(--glass-border);
    color: var(--cream-light);
    background: rgba(255,255,255,.035);
}

.button-secondary:hover {
    background: rgba(255,255,255,.1);
}

/* =====================================
   HERO SECTION
===================================== */

.hero {
    min-height: 690px;
    padding: 100px 0 110px;
    position: relative;
    overflow: hidden;
    background:
        radial-gradient(ellipse at 78% 45%, rgba(201,183,125,.13), transparent 35%),
        linear-gradient(135deg, #274245, #1b3032);
}

.hero::before {
    content: "";
    position: absolute;
    width: 600px;
    height: 600px;
    border: 1px solid rgba(223,214,174,.07);
    border-radius: 50%;
    right: -200px;
    top: -160px;
    pointer-events: none;
}

.hero > .container {
    display: grid;
    grid-template-columns: 1.1fr .9fr;
    align-items: center;
    gap: 50px;
}

.hero-content {
    position: relative;
    z-index: 2;
}

.eyebrow {
    color: var(--cream);
    font-size: .76rem;
    font-weight: 800;
    letter-spacing: 3px;
    text-transform: uppercase;
    margin-bottom: 22px;
}

.hero h1 {
    font-family: 'Manrope', sans-serif;
    font-size: clamp(3.5rem, 7vw, 6.5rem);
    font-weight: 800;
    line-height: .99;
    letter-spacing: -4px;
    color: var(--cream-light);
    margin-bottom: 28px;
}

.hero h1 span,
.section-heading h2 span,
.drone-content h2 span,
.cta-card h2 span {
    color: var(--cream);
}

.hero-description {
    max-width: 560px;
    color: var(--muted);
    font-size: 1.05rem;
    line-height: 1.9;
    margin-bottom: 32px;
}

.hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 14px;
}

.hero-note {
    margin-top: 35px;
    font-size: .82rem;
    color: var(--muted);
    display: flex;
    align-items: center;
    gap: 10px;
}

.status-dot {
    width: 8px;
    height: 8px;
    background: #B9D6A3;
    border-radius: 50%;
    box-shadow: 0 0 14px #B9D6A3;
}

/* =====================================
   HERO VISUAL
===================================== */

.hero-visual {
    height: 510px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-orbit {
    position: absolute;
    border: 1px solid rgba(223,214,174,.2);
    border-radius: 50%;
    pointer-events: none;
}

.orbit-one {
    width: 360px;
    height: 360px;
    animation: rotateOrbit 30s linear infinite;
}

.orbit-two {
    width: 490px;
    height: 490px;
    border-style: dashed;
    opacity: .6;
    animation: rotateOrbit 45s linear infinite reverse;
}

.hero-center {
    width: 220px;
    height: 220px;
    border-radius: 50%;
    border: 1px solid rgba(223,214,174,.4);
    background: linear-gradient(145deg, rgba(223,214,174,.15), rgba(255,255,255,.025));
    box-shadow: 0 0 80px rgba(223,214,174,.1),
                inset 0 0 40px rgba(223,214,174,.06);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    position: relative;
    z-index: 2;
}

.hero-symbol {
    font-family: 'Manrope', sans-serif;
    font-size: 5rem;
    font-weight: 800;
    color: var(--cream);
    line-height: 1.1;
}

.hero-center p {
    font-weight: 800;
    letter-spacing: 4px;
    font-size: .9rem;
}

.hero-center span {
    color: var(--muted);
    font-size: .55rem;
    letter-spacing: 2px;
    margin-top: 5px;
}

.floating-card {
    position: absolute;
    z-index: 3;
    padding: 17px 20px;
    width: 190px;
    background: rgba(35,63,65,.9);
    border: 1px solid var(--glass-border);
    border-radius: 15px;
    backdrop-filter: blur(15px);
    box-shadow: 0 15px 45px rgba(0,0,0,.2);
    animation: floatCard 5s ease-in-out infinite;
}

.floating-card span {
    color: var(--gold);
    font-size: .7rem;
    letter-spacing: 2px;
}

.floating-card strong {
    display: block;
    font-size: .9rem;
    margin: 5px 0;
}

.floating-card small {
    color: var(--muted);
    font-size: .72rem;
}

.floating-card-one {
    top: 40px;
    left: 0;
}

.floating-card-two {
    bottom: 55px;
    right: 0;
    animation-delay: 1s;
}

.floating-card-three {
    top: 200px;
    right: -25px;
    animation-delay: 2s;
}

@keyframes rotateOrbit {
    to { transform: rotate(360deg); }
}

@keyframes floatCard {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-12px); }
}

/* =====================================
   GENERAL SECTIONS
===================================== */

.section {
    padding: 105px 0;
}

.introduction {
    background: var(--dark-deep);
}

.section-heading {
    max-width: 760px;
    margin-bottom: 55px;
}

.section-heading h2,
.drone-content h2,
.cta-card h2 {
    font-family: 'Manrope', sans-serif;
    font-size: clamp(2.3rem, 5vw, 4rem);
    line-height: 1.12;
    letter-spacing: -2px;
    margin-bottom: 22px;
}

.section-heading > p:last-child {
    color: var(--muted);
    font-size: 1rem;
    line-height: 1.9;
    max-width: 700px;
}

/* =====================================
   FEATURE GRID
===================================== */

.features-section {
    background:
        radial-gradient(ellipse at 10% 10%, rgba(201,183,125,.07), transparent 30%),
        var(--dark);
}

.feature-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0,1fr));
    gap: 20px;
}

.feature-card {
    min-height: 280px;
    display: flex;
    flex-direction: column;
    padding: 29px;
    border: 1px solid var(--glass-border);
    border-radius: var(--radius);
    background: linear-gradient(145deg, rgba(255,255,255,.075), rgba(255,255,255,.018));
    transition: transform var(--transition),
                background var(--transition),
                border-color var(--transition),
                box-shadow var(--transition);
    position: relative;
    overflow: hidden;
}

.feature-card::before {
    content: "";
    position: absolute;
    width: 170px;
    height: 170px;
    border-radius: 50%;
    background: rgba(223,214,174,.055);
    top: -90px;
    right: -80px;
    transition: transform .5s ease;
}

.feature-card:hover {
    transform: translateY(-8px);
    border-color: rgba(223,214,174,.5);
    background: rgba(255,255,255,.095);
    box-shadow: 0 20px 50px rgba(0,0,0,.15);
}

.feature-card:hover::before {
    transform: scale(1.7);
}

.feature-icon {
    width: 54px;
    height: 54px;
    border-radius: 15px;
    display: grid;
    place-items: center;
    font-size: 1.8rem;
    color: var(--cream);
    background: rgba(223,214,174,.1);
    border: 1px solid var(--glass-border);
    margin-bottom: 24px;
}

.feature-number {
    color: var(--gold);
    font-size: .67rem;
    font-weight: 800;
    letter-spacing: 2px;
    margin-bottom: 10px;
}

.feature-card h3 {
    font-family: 'Manrope', sans-serif;
    font-size: 1.35rem;
    margin-bottom: 12px;
}

.feature-card p {
    color: var(--muted);
    font-size: .88rem;
    line-height: 1.8;
    margin-bottom: 20px;
}

.feature-link {
    color: var(--cream);
    font-size: .82rem;
    font-weight: 700;
    margin-top: auto;
}

/* =====================================
   DRONE SECTION
===================================== */

.drone-section {
    background:
        radial-gradient(ellipse at 85% 50%, rgba(201,183,125,.13), transparent 40%),
        var(--dark-deep);
}

.drone-content {
    max-width: 720px;
}

.drone-content > p:not(.eyebrow) {
    color: var(--muted);
    line-height: 1.9;
    font-size: 1rem;
    margin-bottom: 30px;
}

/* =====================================
   HOW IT WORKS
===================================== */

.how-section {
    background: var(--dark);
}

.steps-grid {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 20px;
}

.step-card {
    padding: 30px;
    border-radius: var(--radius);
    border: 1px solid var(--glass-border);
    background: var(--glass);
    transition: transform var(--transition);
}

.step-card:hover {
    transform: translateY(-7px);
}

.step-card > span {
    display: inline-grid;
    place-items: center;
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: var(--cream);
    color: var(--dark);
    font-weight: 800;
    margin-bottom: 23px;
}

.step-card h3 {
    font-size: 1.25rem;
    margin-bottom: 10px;
}

.step-card p {
    color: var(--muted);
    font-size: .9rem;
    line-height: 1.8;
}

/* =====================================
   CALL TO ACTION
===================================== */

.cta-section {
    background: var(--dark-deep);
    padding-top: 60px;
}

.cta-card {
    padding: 75px 45px;
    text-align: center;
    border-radius: 30px;
    border: 1px solid rgba(223,214,174,.25);
    background:
        radial-gradient(circle at 50% 0%, rgba(223,214,174,.13), transparent 55%),
        rgba(255,255,255,.035);
}

.cta-card h2 {
    margin-bottom: 20px;
}

.cta-card > p:not(.eyebrow) {
    max-width: 620px;
    margin: 0 auto 30px;
    color: var(--muted);
    line-height: 1.8;
}

/* =====================================
   FOOTER
===================================== */

.site-footer {
    padding: 70px 0 25px;
    background: #14292b;
    border-top: 1px solid var(--glass-border);
}

.footer-main {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr;
    gap: 45px;
    padding-bottom: 55px;
}

.footer-main > div:first-child p {
    color: var(--muted);
    max-width: 270px;
    font-size: .88rem;
    line-height: 1.8;
    margin-top: 15px;
}

.footer-links {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.footer-links h3 {
    color: var(--cream);
    font-size: .95rem;
    margin-bottom: 8px;
}

.footer-links a {
    color: var(--muted);
    font-size: .84rem;
    transition: color var(--transition);
}

.footer-links a:hover {
    color: var(--cream);
}

.footer-bottom {
    border-top: 1px solid rgba(223,214,174,.12);
    padding-top: 23px;
    display: flex;
    justify-content: space-between;
    gap: 15px;
    color: var(--muted);
    font-size: .78rem;
}

/* =====================================
   REVEAL ANIMATIONS
===================================== */

.reveal {
    opacity: 1;
    transform: none;
}

.js-enabled .reveal {
    opacity: 0;
    transform: translateY(25px);
    transition: opacity .75s ease, transform .75s ease;
}

.js-enabled .reveal.visible {
    opacity: 1;
    transform: translateY(0);
}

/* =====================================
   HEADER SCROLL EFFECT
===================================== */

.header-scrolled {
    background: rgba(16,36,38,.96);
    box-shadow: 0 10px 35px rgba(0,0,0,.18);
}

.button-pressed {
    transform: scale(.97) !important;
}

.keyboard-navigation :focus-visible {
    outline: 3px solid var(--cream);
    outline-offset: 5px;
}

/* =====================================
   RESPONSIVE DESIGN
===================================== */

@media (max-width: 1050px) {
    .site-header nav {
        gap: 13px;
    }

    .site-header nav a {
        font-size: .79rem;
    }

    .hero > .container {
        gap: 20px;
    }

    .floating-card-three {
        right: -5px;
    }
}

@media (max-width: 850px) {
    .site-header .container {
        min-height: 72px;
    }

    .menu-toggle {
        display: block;
    }

    .site-header nav {
        display: none;
        position: absolute;
        top: 72px;
        left: 0;
        width: 100%;
        padding: 20px 5%;
        background: rgba(22,43,45,.98);
        border-bottom: 1px solid var(--glass-border);
        flex-direction: column;
        align-items: stretch;
        gap: 0;
    }

    .site-header nav.nav-open {
        display: flex;
    }

    .site-header nav a {
        padding: 13px 5px;
        font-size: .95rem;
        border-bottom: 1px solid rgba(255,255,255,.06);
    }

    .hero > .container {
        grid-template-columns: 1fr;
    }

    .hero {
        padding: 80px 0 50px;
    }

    .hero-content {
        text-align: center;
    }

    .hero-description {
        margin-left: auto;
        margin-right: auto;
    }

    .hero-actions,
    .hero-note {
        justify-content: center;
    }

    .hero-visual {
        height: 450px;
        max-width: 550px;
        width: 100%;
        margin: auto;
    }

    .feature-grid {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

    .footer-main {
        grid-template-columns: repeat(2,1fr);
    }
}

@media (max-width: 560px) {
    .container {
        width: 90%;
    }

    .hero {
        padding-top: 65px;
    }

    .hero h1 {
        font-size: clamp(3rem, 13vw, 4.3rem);
        letter-spacing: -2.5px;
    }

    .hero-description {
        font-size: .94rem;
    }

    .hero-visual {
        height: 370px;
    }

    .hero-center {
        width: 165px;
        height: 165px;
    }

    .hero-symbol {
        font-size: 3.8rem;
    }

    .orbit-one {
        width: 260px;
        height: 260px;
    }

    .orbit-two {
        width: 340px;
        height: 340px;
    }

    .floating-card {
        width: 145px;
        padding: 12px;
    }

    .floating-card strong {
        font-size: .78rem;
    }

    .floating-card small {
        font-size: .64rem;
    }

    .floating-card-one {
        top: 8px;
        left: -5px;
    }

    .floating-card-two {
        bottom: 8px;
        right: -5px;
    }

    .floating-card-three {
        top: 145px;
        right: -5px;
    }

    .section {
        padding: 75px 0;
    }

    .section-heading h2,
    .drone-content h2,
    .cta-card h2 {
        font-size: 2.4rem;
        letter-spacing: -1.3px;
    }

    .feature-grid,
    .steps-grid {
        grid-template-columns: 1fr;
    }

    .feature-card {
        min-height: 250px;
    }

    .cta-card {
        padding: 50px 20px;
    }

    .footer-main {
        grid-template-columns: 1fr 1fr;
        gap: 35px 20px;
    }

    .footer-bottom {
        flex-direction: column;
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }

    .js-enabled .reveal {
        opacity: 1;
        transform: none;
    }
}
