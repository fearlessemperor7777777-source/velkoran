
"use strict";

/* =========================================================
   VELKORAN - MAIN WEBSITE JAVASCRIPT
   ========================================================= */

/* ELEMENTS */

const menuToggle = document.getElementById("menuToggle");
const navLinks = document.getElementById("navLinks");

const mainSOS = document.getElementById("mainSOS");
const heroSOS = document.getElementById("heroSOS");
const sosModal = document.getElementById("sosModal");
const cancelSOS = document.getElementById("cancelSOS");
const confirmSOS = document.getElementById("confirmSOS");

const locationMessage = document.getElementById("locationMessage");
const coordinates = document.getElementById("coordinates");
const mapStatus = document.getElementById("mapStatus");
const mapFrame = document.getElementById("mapFrame");

const getLocationButton = document.getElementById("getLocation");

const sosLatitude = document.getElementById("sosLatitude");
const sosLongitude = document.getElementById("sosLongitude");
const sosForm = document.getElementById("sosForm");

/* STATE */

let currentLatitude = null;
let currentLongitude = null;

let lastShakeTime = 0;
let shakeEnabled = false;
let lastShake = { x: 0, y: 0, z: 0 };

let locationRequestInProgress = false;

/* =========================================================
   1. MOBILE NAVIGATION
   ========================================================= */

if (menuToggle && navLinks) {
    menuToggle.addEventListener("click", () => {
        const isOpen = navLinks.classList.toggle("open");

        menuToggle.setAttribute(
            "aria-expanded",
            String(isOpen)
        );
    });

    navLinks.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", () => {
            navLinks.classList.remove("open");
            menuToggle.setAttribute("aria-expanded", "false");
        });
    });
}

/* =========================================================
   2. SCROLL REVEAL ANIMATIONS
   ========================================================= */

const revealElements = document.querySelectorAll(".reveal");

if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver(
        entries => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("visible");
                    revealObserver.unobserve(entry.target);
                }
            });
        },
        {
            threshold: 0.12
        }
    );

    revealElements.forEach(element => {
        revealObserver.observe(element);
    });
} else {
    revealElements.forEach(element => {
        element.classList.add("visible");
    });
}

/* =========================================================
   3. GPS LOCATION
   ========================================================= */

function updateLocationDisplay(latitude, longitude) {
    currentLatitude = latitude;
    currentLongitude = longitude;

    if (coordinates) {
        coordinates.textContent =
            "Latitude: " + latitude.toFixed(6) +
            " | Longitude: " + longitude.toFixed(6);
    }

    if (mapStatus) {
        mapStatus.textContent = "GPS coordinates captured";
    }

    if (mapFrame) {
        mapFrame.src =
            "https://www.openstreetmap.org/export/embed.html?marker=" +
            encodeURIComponent(latitude + "," + longitude) +
            "&zoom=16";
    }
}

function getCurrentLocation() {
    return new Promise((resolve, reject) => {
        if (!navigator.geolocation) {
            reject(
                new Error("Your browser does not support GPS location.")
            );
            return;
        }

        navigator.geolocation.getCurrentPosition(
            position => {
                const latitude = position.coords.latitude;
                const longitude = position.coords.longitude;

                updateLocationDisplay(latitude, longitude);

                resolve({
                    latitude,
                    longitude
                });
            },

            error => {
                let message = "Unable to access your location.";

                if (error.code === 1) {
                    message = "Location permission was denied.";
                } else if (error.code === 2) {
                    message = "Your location is unavailable.";
                } else if (error.code === 3) {
                    message = "Location request timed out.";
                }

                reject(new Error(message));
            },

            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );
    });
}

/* LOCATION BUTTON */

if (getLocationButton) {
    getLocationButton.addEventListener("click", async () => {
        if (locationRequestInProgress) return;

        locationRequestInProgress = true;
        getLocationButton.disabled = true;
        getLocationButton.textContent = "GETTING LOCATION...";

        if (mapStatus) {
            mapStatus.textContent = "Requesting GPS permission...";
        }

        try {
            await getCurrentLocation();
        } catch (error) {
            if (mapStatus) {
                mapStatus.textContent = error.message;
            }

            if (coordinates) {
                coordinates.textContent = error.message;
            }
        } finally {
            locationRequestInProgress = false;
            getLocationButton.disabled = false;
            getLocationButton.textContent = "⌖ GET MY LOCATION";
        }
    });
}

/* =========================================================
   4. SOS CONFIRMATION MODAL
   ========================================================= */

function openSOSModal() {
    if (!sosModal) return;

    if (locationMessage) {
        locationMessage.textContent = "";
    }

    if (confirmSOS) {
        confirmSOS.disabled = false;
        confirmSOS.textContent = "CONFIRM SOS";
    }

    sosModal.classList.add("show");
    document.body.style.overflow = "hidden";
}

function closeSOSModal() {
    if (!sosModal) return;

    sosModal.classList.remove("show");
    document.body.style.overflow = "";
}

if (mainSOS) {
    mainSOS.addEventListener("click", openSOSModal);
}

if (heroSOS) {
    heroSOS.addEventListener("click", openSOSModal);
}

if (cancelSOS) {
    cancelSOS.addEventListener("click", closeSOSModal);
}

/* Click outside modal to close */

if (sosModal) {
    sosModal.addEventListener("click", event => {
        if (event.target === sosModal) {
            closeSOSModal();
        }
    });
}

/* =========================================================
   5. SOS SUBMISSION
   ========================================================= */

if (confirmSOS) {
    confirmSOS.addEventListener("click", async () => {
        if (locationRequestInProgress) return;

        locationRequestInProgress = true;

        confirmSOS.disabled = true;
        confirmSOS.textContent = "GETTING LOCATION...";

        if (locationMessage) {
            locationMessage.textContent =
                "Please allow GPS access.";
        }

        try {
            const location = await getCurrentLocation();

            if (sosLatitude) {
                sosLatitude.value = location.latitude;
            }

            if (sosLongitude) {
                sosLongitude.value = location.longitude;
            }

            if (locationMessage) {
                locationMessage.textContent =
                    "Location captured. Preparing emergency alert...";
            }

            if (sosForm) {
                sosForm.requestSubmit();
            } else {
                throw new Error("SOS form is unavailable.");
            }

        } catch (error) {
            if (locationMessage) {
                locationMessage.textContent =
                    error.message +
                    " If you are in immediate danger, call 112.";
            }

            confirmSOS.disabled = false;
            confirmSOS.textContent = "RETRY LOCATION";

        } finally {
            locationRequestInProgress = false;
        }
    });
}

/* =========================================================
   6. SHAKE SOS
   ========================================================= */

function handleMotion(event) {
    if (!shakeEnabled) return;

    const acceleration = event.accelerationIncludingGravity;

    if (!acceleration) return;

    const x = acceleration.x || 0;
    const y = acceleration.y || 0;
    const z = acceleration.z || 0;

    const difference =
        Math.abs(x - lastShake.x) +
        Math.abs(y - lastShake.y) +
        Math.abs(z - lastShake.z);

    lastShake = { x, y, z };

    const now = Date.now();

    if (
        difference > 28 &&
        now - lastShakeTime > 4000
    ) {
        lastShakeTime = now;
        openSOSModal();
    }
}

async function enableShakeSOS() {
    if (typeof DeviceMotionEvent === "undefined") {
        alert("Motion detection is not supported by this device.");
        return false;
    }

    if (
        typeof DeviceMotionEvent.requestPermission === "function"
    ) {
        try {
            const permission =
                await DeviceMotionEvent.requestPermission();

            if (permission !== "granted") {
                alert("Motion permission was not granted.");
                return false;
            }

        } catch (error) {
            alert("Unable to request motion permission.");
            return false;
        }
    }

    if (!shakeEnabled) {
        shakeEnabled = true;

        window.addEventListener(
            "devicemotion",
            handleMotion
        );
    }

    alert(
        "Shake SOS enabled for this session. " +
        "Shake your phone to open the SOS confirmation."
    );

    return true;
}

/*
 * Temporary activation function.
 * We will add a visible Shake SOS settings control later.
 */
window.enableShakeSOS = enableShakeSOS;

/* =========================================================
   7. CHATBOT
   ========================================================= */

const chatLaunch = document.getElementById("chatLaunch");
const chatWindow = document.getElementById("chatWindow");
const chatClose = document.getElementById("chatClose");
const chatMessages = document.getElementById("chatMessages");

const chatForm = document.getElementById("chatForm");
const chatInput = document.getElementById("chatInput");

if (chatLaunch && chatWindow) {
    chatLaunch.addEventListener("click", () => {
        chatWindow.classList.toggle("open");

        if (chatWindow.classList.contains("open") && chatInput) {
            chatInput.focus();
        }
    });
}

if (chatClose && chatWindow) {
    chatClose.addEventListener("click", () => {
        chatWindow.classList.remove("open");
    });
}

/* Add chatbot message */

function addChatMessage(message, type = "") {
    if (!chatMessages) return;

    const messageElement = document.createElement("div");

    messageElement.className = "chat-msg " + type;

    // Use textContent to avoid inserting unsafe HTML.
    messageElement.textContent = message;

    chatMessages.appendChild(messageElement);

    chatMessages.scrollTop = chatMessages.scrollHeight;
}

/* Basic FAQ assistant */

function getBotReply(message) {
    const question = message.toLowerCase();

    if (
        question.includes("sos") ||
        question.includes("emergency")
    ) {
        return (
            "Use the SOS button and confirm the alert. " +
            "For immediate emergency assistance in India, call 112."
        );
    }

    if (
        question.includes("location") ||
        question.includes("gps") ||
        question.includes("map")
    ) {
        return (
            "Open the Live Map section and select Get My Location. " +
            "Your browser will request location permission."
        );
    }

    if (question.includes("drone")) {
        return (
            "The VELKORAN drone concept includes aerial observation " +
            "and GPS-based location awareness."
        );
    }

    if (
        question.includes("apk") ||
        question.includes("download")
    ) {
        return (
            "Visit the Download section to access the Android application link."
        );
    }

    if (question.includes("shake")) {
        return (
            "Shake SOS uses device motion permission. " +
            "It must be enabled on a supported mobile browser."
        );
    }

    if (
        question.includes("help") ||
        question.includes("contact")
    ) {
        return (
            "For national emergency assistance in India, call 112. " +
            "You can find additional numbers in the Emergency section."
        );
    }

    return (
        "I can help with SOS, GPS location, maps, Shake SOS, " +
        "drone features and APK downloads. What would you like to know?"
    );
}

/* Chat form */

if (chatForm) {
    chatForm.addEventListener("submit", event => {
        event.preventDefault();

        const message = chatInput.value.trim();

        if (!message) return;

        addChatMessage(message, "user");

        chatInput.value = "";

        setTimeout(() => {
            addChatMessage(getBotReply(message));
        }, 350);
    });
}

/* =========================================================
   8. KEYBOARD ACCESSIBILITY
   ========================================================= */

document.addEventListener("keydown", event => {
    if (event.key === "Escape") {
        closeSOSModal();

        if (chatWindow) {
            chatWindow.classList.remove("open");
        }

        if (navLinks) {
            navLinks.classList.remove("open");
        }

        if (menuToggle) {
            menuToggle.setAttribute("aria-expanded", "false");
        }
    }
});

/* =========================================================
   9. INITIALIZATION
   ========================================================= */

document.addEventListener("DOMContentLoaded", () => {
    console.log("VELKORAN website interface initialized.");

    console.log(
        "GPS: Available when browser permission is granted."
    );

    console.log(
        "Shake SOS: Enable through window.enableShakeSOS()."
    );
});
