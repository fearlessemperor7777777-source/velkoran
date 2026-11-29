
/* ==========================================================
   VELKORAN — INTERACTIVE WEBSITE
   Homepage JavaScript
   ========================================================== */

"use strict";

document.addEventListener("DOMContentLoaded", () => {

    /* ------------------------------------------------------
       1. MOBILE NAVIGATION
    ------------------------------------------------------ */

    const menuButton = document.getElementById("mobileMenuButton");
    const navigation = document.getElementById("desktopNav");

    if (menuButton && navigation) {

        menuButton.setAttribute("aria-expanded", "false");

        menuButton.addEventListener("click", () => {

            const isOpen = navigation.classList.toggle("open");

            menuButton.setAttribute(
                "aria-expanded",
                String(isOpen)
            );

            menuButton.setAttribute(
                "aria-label",
                isOpen ? "Close navigation" : "Open navigation"
            );

        });

        // Close menu after selecting a navigation link.
        navigation.querySelectorAll("a").forEach(link => {

            link.addEventListener("click", () => {

                navigation.classList.remove("open");

                menuButton.setAttribute("aria-expanded", "false");
                menuButton.setAttribute("aria-label", "Open navigation");

            });

        });

        // Close menu when clicking outside it.
        document.addEventListener("click", event => {

            if (
                !navigation.contains(event.target) &&
                !menuButton.contains(event.target)
            ) {

                navigation.classList.remove("open");

                menuButton.setAttribute("aria-expanded", "false");
                menuButton.setAttribute("aria-label", "Open navigation");

            }

        });

        // Close menu with Escape.
        document.addEventListener("keydown", event => {

            if (event.key === "Escape") {

                navigation.classList.remove("open");

                menuButton.setAttribute("aria-expanded", "false");
                menuButton.setAttribute("aria-label", "Open navigation");

            }

        });

    }


    /* ------------------------------------------------------
       2. HEADER SCROLL EFFECT
    ------------------------------------------------------ */

    const header = document.querySelector(".main-header");

    function updateHeader() {

        if (!header) return;

        if (window.scrollY > 35) {

            header.classList.add("header-scrolled");

        } else {

            header.classList.remove("header-scrolled");

        }

    }

    window.addEventListener("scroll", updateHeader, {
        passive: true
    });

    updateHeader();


    /* ------------------------------------------------------
       3. SCROLL REVEAL ANIMATIONS
    ------------------------------------------------------ */

    const revealElements = document.querySelectorAll(
        ".section-heading, .feature-card, .how-panel, " +
        ".drone-content, .drone-visual, .final-cta, " +
        ".intro-strip-item, .hero-content, .hero-visual"
    );

    const reduceMotion = window.matchMedia(
        "(prefers-reduced-motion: reduce)"
    ).matches;

    if (reduceMotion || !("IntersectionObserver" in window)) {

        revealElements.forEach(element => {
            element.classList.add("visible");
        });

    } else {

        revealElements.forEach((element, index) => {

            element.classList.add("reveal");

            if (element.classList.contains("feature-card")) {

                element.style.transitionDelay =
                    `${(index % 3) * 90}ms`;

            }

        });

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {

                entries.forEach(entry => {

                    if (entry.isIntersecting) {

                        entry.target.classList.add("visible");

                        observer.unobserve(entry.target);

                    }

                });

            },
            {
                threshold: 0.12,
                rootMargin: "0px 0px -35px 0px"
            }
        );

        revealElements.forEach(element => {
            revealObserver.observe(element);
        });

    }


    /* ------------------------------------------------------
       4. FEATURE CARD POINTER EFFECT
    ------------------------------------------------------ */

    const featureCards = document.querySelectorAll(".feature-card");

    const canUsePointerEffect =
        window.matchMedia("(hover: hover) and (pointer: fine)").matches &&
        !reduceMotion;

    if (canUsePointerEffect) {

        featureCards.forEach(card => {

            card.addEventListener("pointermove", event => {

                const rect = card.getBoundingClientRect();

                const x = event.clientX - rect.left;
                const y = event.clientY - rect.top;

                const centerX = rect.width / 2;
                const centerY = rect.height / 2;

                const rotateX = ((centerY - y) / centerY) * 2.5;
                const rotateY = ((x - centerX) / centerX) * 2.5;

                card.style.transform =
                    `perspective(900px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px)`;

            });

            card.addEventListener("pointerleave", () => {

                card.style.transform = "";

            });

        });

    }


    /* ------------------------------------------------------
       5. ACTIVE NAVIGATION LINK
    ------------------------------------------------------ */

    const sections = document.querySelectorAll(
        "#platform, .how-section, .drone-section"
    );

    const navLinks = document.querySelectorAll(
        ".desktop-nav .nav-link"
    );

    if ("IntersectionObserver" in window && sections.length > 0) {

        const sectionObserver = new IntersectionObserver(
            entries => {

                entries.forEach(entry => {

                    if (!entry.isIntersecting) return;

                    navLinks.forEach(link => {
                        link.classList.remove("active");
                    });

                    const sectionId = entry.target.id;

                    const matchingLink = document.querySelector(
                        `.desktop-nav a[href="#${sectionId}"]`
                    );

                    if (matchingLink) {
                        matchingLink.classList.add("active");
                    }

                });

            },
            {
                threshold: 0.35
            }
        );

        sections.forEach(section => {
            sectionObserver.observe(section);
        });

    }


    /* ------------------------------------------------------
       6. SMOOTH INTERNAL NAVIGATION
    ------------------------------------------------------ */

    document.querySelectorAll('a[href^="#"]').forEach(link => {

        link.addEventListener("click", event => {

            const targetId = link.getAttribute("href");

            if (!targetId || targetId === "#") return;

            const target = document.querySelector(targetId);

            if (!target) return;

            event.preventDefault();

            target.scrollIntoView({
                behavior: reduceMotion ? "auto" : "smooth",
                block: "start"
            });

        });

    });


    /* ------------------------------------------------------
       7. BUTTON CLICK FEEDBACK
    ------------------------------------------------------ */

    const actionButtons = document.querySelectorAll(
        ".primary-button, .secondary-button, .nav-register"
    );

    actionButtons.forEach(button => {

        button.addEventListener("pointerdown", () => {

            button.classList.add("button-pressed");

        });

        const releaseButton = () => {

            button.classList.remove("button-pressed");

        };

        button.addEventListener("pointerup", releaseButton);
        button.addEventListener("pointerleave", releaseButton);

    });


    /* ------------------------------------------------------
       8. ACCESSIBILITY
    ------------------------------------------------------ */

    // Make keyboard focus visible.
    document.addEventListener("keydown", event => {

        if (event.key === "Tab") {

            document.body.classList.add("keyboard-navigation");

        }

    });

    document.addEventListener("pointerdown", () => {

        document.body.classList.remove("keyboard-navigation");

    });


    /* ------------------------------------------------------
       9. PAGE INITIALIZATION
    ------------------------------------------------------ */

    document.documentElement.classList.add("js-enabled");

    console.log("VELKORAN interactive homepage initialized.");

});
