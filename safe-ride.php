
<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#274245">
<title>Safe Ride | VELKORAN</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet"
 href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
 integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
 crossorigin="">

<style>
:root {
    --sr-dark:#274245;
    --sr-deep:#1b3032;
    --sr-cream:#DFD6AE;
    --sr-glass:rgba(255,255,255,.07);
    --sr-border:rgba(223,214,174,.2);
}
body {background:var(--sr-dark);color:var(--sr-cream)}
.sr-page {width:min(1150px,92%);margin:auto;padding:48px 0 80px}
.sr-heading {margin-bottom:28px}
.sr-heading h1 {font-size:clamp(2rem,5vw,3.5rem);margin:8px 0}
.sr-heading p {line-height:1.7;opacity:.8;max-width:700px}
.sr-grid {display:grid;grid-template-columns:1fr 1fr;gap:20px}
.sr-panel {
    padding:22px;border:1px solid var(--sr-border);
    background:var(--sr-glass);border-radius:20px;
    backdrop-filter:blur(18px);margin-bottom:20px;
}
.sr-panel h2 {margin:0 0 17px}
.sr-field {display:flex;flex-direction:column;gap:7px;margin-bottom:15px}
.sr-field label {font-size:.9rem;opacity:.85}
.sr-field input,.sr-field textarea {
    width:100%;padding:13px 14px;border-radius:11px;
    border:1px solid var(--sr-border);
    background:rgba(255,255,255,.08);
    color:var(--sr-cream);outline:none;font:inherit;
}
.sr-field input::placeholder,.sr-field textarea::placeholder {
    color:rgba(223,214,174,.55)
}
.sr-field input:focus,.sr-field textarea:focus {
    border-color:var(--sr-cream)
}
.sr-actions {display:flex;flex-wrap:wrap;gap:10px}
.sr-btn {
    border:1px solid var(--sr-border);
    border-radius:12px;padding:12px 17px;
    color:var(--sr-cream);background:rgba(255,255,255,.07);
    cursor:pointer;font-weight:650;transition:.2s;
}
.sr-btn:hover {transform:translateY(-2px);background:var(--sr-cream);color:var(--sr-deep)}
.sr-btn.primary {background:var(--sr-cream);color:var(--sr-deep)}
.sr-btn.danger {background:#a63c36;color:white;border-color:#a63c36}
.sr-btn:disabled {opacity:.5;cursor:not-allowed}
.sr-map {height:420px;border-radius:16px;overflow:hidden;background:#dce3dd}
.sr-status {font-size:.9rem;line-height:1.6;opacity:.85;margin-top:14px}
.sr-stats {display:grid;grid-template-columns:repeat(3,1fr);gap:10px}
.sr-stat {
    border:1px solid var(--sr-border);border-radius:14px;
    padding:15px;background:rgba(255,255,255,.04)
}
.sr-stat strong {display:block;font-size:1.25rem;margin-bottom:5px}
.sr-stat span {font-size:.78rem;opacity:.7}
.sr-notice {font-size:.84rem;opacity:.72;line-height:1.7;margin-top:15px}
.sr-full {grid-column:1/-1}
@media(max-width:750px) {
    .sr-grid {grid-template-columns:1fr}
    .sr-full {grid-column:auto}
    .sr-map {height:350px}
    .sr-stats {grid-template-columns:1fr 1fr 1fr}
    .sr-panel {padding:16px}
}
</style>
</head>

<body>

<header class="site-header">
    <div class="container">
        <a href="index.php" class="logo">VELKORAN</a>
        <nav>
            <a href="index.php">Home</a>
            <a href="sos.php">SOS</a>
            <a href="nearby-safety.php">Nearby Safety</a>
            <a href="safe-ride.php" aria-current="page">Safe Ride</a>
        </nav>
    </div>
</header>

<main class="sr-page">

<section class="sr-heading">
    <p>VELKORAN JOURNEY PROTECTION</p>
    <h1>Your Journey. <span>Your Safety.</span></h1>
    <p>
        Plan your route, monitor your location while travelling,
        and share your journey details with someone you trust.
    </p>
</section>

<div class="sr-grid">

    <section class="sr-panel">
        <h2>01 · Journey Details</h2>

        <form id="journeyForm">
            <div class="sr-field">
                <label for="destination">Destination</label>
                <input id="destination" type="text"
                    placeholder="Enter destination or address" required>
            </div>

            <div class="sr-field">
                <label for="vehicle">Vehicle / Ride Details</label>
                <input id="vehicle" type="text"
                    placeholder="e.g. Car, taxi, bus or vehicle number">
            </div>

            <div class="sr-field">
                <label for="driver">Driver Name (optional)</label>
                <input id="driver" type="text"
                    placeholder="Enter driver name">
            </div>

            <div class="sr-field">
                <label for="guardian">Guardian / Trusted Contact</label>
                <input id="guardian" type="tel"
                    placeholder="Enter contact number with country code">
            </div>

            <div class="sr-actions">
                <button class="sr-btn primary" type="submit" id="startBtn">
                    Start Safe Journey
                </button>
                <button class="sr-btn" type="button" id="shareBtn" disabled>
                    Share Journey
                </button>
            </div>
        </form>

        <div class="sr-status" id="journeyStatus" role="status" aria-live="polite">
            Enter your destination and start your journey.
        </div>
    </section>

    <section class="sr-panel">
        <h2>02 · Journey Status</h2>

        <div class="sr-stats">
            <div class="sr-stat">
                <strong id="distanceValue">--</strong>
                <span>Distance left</span>
            </div>
            <div class="sr-stat">
                <strong id="etaValue">--</strong>
                <span>Estimated time</span>
            </div>
            <div class="sr-stat">
                <strong id="gpsValue">OFF</strong>
                <span>GPS status</span>
            </div>
        </div>

        <div style="margin-top:20px">
            <p><strong>Destination:</strong> <span id="destinationLabel">Not set</span></p>
            <p><strong>Vehicle:</strong> <span id="vehicleLabel">Not provided</span></p>
            <p><strong>Driver:</strong> <span id="driverLabel">Not provided</span></p>
        </div>

        <div class="sr-actions" style="margin-top:20px">
            <button class="sr-btn danger" id="stopBtn" type="button" disabled>
                End Journey
            </button>
            <a class="sr-btn" href="sos.php" style="text-decoration:none">
                Emergency SOS
            </a>
        </div>

        <p class="sr-status" id="trackingStatus">
            GPS tracking has not started.
        </p>
    </section>

    <section class="sr-panel sr-full">
        <h2>03 · Live Journey Map</h2>
        <div id="rideMap" class="sr-map"
            aria-label="Map displaying your journey route"></div>
        <p class="sr-notice">
            The map uses OpenStreetMap street data and OSRM route information.
            Your GPS position updates while this page remains open and location
            permission is active.
        </p>
    </section>

    <section class="sr-panel sr-full">
        <h2>04 · Guardian Sharing</h2>
        <p style="line-height:1.7;opacity:.8">
            Share your journey information with a trusted contact.
            You can send your current location and destination through your
            phone's sharing options.
        </p>

        <div class="sr-actions">
            <button class="sr-btn primary" id="guardianShareBtn" type="button" disabled>
                Share with Guardian
            </button>
            <button class="sr-btn" id="copyLocationBtn" type="button" disabled>
                Copy Current Location
            </button>
        </div>

        <p class="sr-notice">
            Sharing sends a location snapshot or message. This version does
            not provide continuous remote guardian tracking, automatic
            missed-check-in alerts, or server-side trip history.
        </p>
    </section>

</div>

<p class="sr-notice">
    <strong>Emergency reminder:</strong> In India, call 112 for emergency
    assistance. VELKORAN does not automatically dispatch police or
    emergency services. Do not use your phone while driving.
</p>

</main>

<script
 src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
 integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
 crossorigin="">
</script>

<script>
(() => {
    "use strict";

    const $ = id => document.getElementById(id);

    const map = L.map("rideMap").setView([20.5937, 78.9629], 5);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    let currentPosition = null;
    let destinationPosition = null;
    let currentMarker = null;
    let destinationMarker = null;
    let routeLayer = null;
    let watchId = null;
    let journeyActive = false;
    let lastRouteRequest = 0;
    let routeRequestInProgress = false;

    function status(message) {
        $("journeyStatus").textContent = message;
    }

    function trackingStatus(message) {
        $("trackingStatus").textContent = message;
    }

    function distanceKm(a, b) {
        const rad = value => value * Math.PI / 180;
        const dLat = rad(b.lat - a.lat);
        const dLon = rad(b.lon - a.lon);

        const x =
            Math.sin(dLat / 2) ** 2 +
            Math.cos(rad(a.lat)) *
            Math.cos(rad(b.lat)) *
            Math.sin(dLon / 2) ** 2;

        return 6371 * 2 * Math.atan2(Math.sqrt(x), Math.sqrt(1 - x));
    }

    async function geocodeDestination(query) {
        const url = new URL("https://nominatim.openstreetmap.org/search");
        url.searchParams.set("q", query);
        url.searchParams.set("format", "jsonv2");
        url.searchParams.set("limit", "1");

        const response = await fetch(url.toString(), {
            headers: { "Accept": "application/json" }
        });

        if (!response.ok) throw new Error("Destination search failed.");

        const results = await response.json();
        if (!results.length) throw new Error("Destination not found. Try a more specific address.");

        return {
            lat: Number(results[0].lat),
            lon: Number(results[0].lon),
            name: results[0].display_name
        };
    }

    async function drawRoute() {
        if (!currentPosition || !destinationPosition || routeRequestInProgress) {
            return;
        }

        const now = Date.now();
        if (now - lastRouteRequest < 15000) return;

        routeRequestInProgress = true;
        lastRouteRequest = now;

        try {
            const url =
                "https://router.project-osrm.org/route/v1/driving/" +
                currentPosition.lon + "," + currentPosition.lat + ";" +
                destinationPosition.lon + "," + destinationPosition.lat +
                "?overview=full&geometries=geojson";

            const response = await fetch(url);
            if (!response.ok) throw new Error("Route service unavailable.");

            const data = await response.json();
            const route = data.routes?.[0];

            if (!route) throw new Error("No driving route found.");

            if (routeLayer) map.removeLayer(routeLayer);

            routeLayer = L.geoJSON(route.geometry, {
                style: { color: "#dfd6ae", weight: 6, opacity: .9 }
            }).addTo(map);

            const km = route.distance / 1000;
            const minutes = Math.max(1, Math.round(route.duration / 60));

            $("distanceValue").textContent = km.toFixed(1) + " km";
            $("etaValue").textContent = minutes + " min";

            map.fitBounds(routeLayer.getBounds(), { padding: [35, 35] });

        } catch (error) {
            console.error(error);
            trackingStatus("Unable to refresh route. Your GPS position may still update.");
        } finally {
            routeRequestInProgress = false;
        }
    }

    function updateLocation(position) {
        currentPosition = {
            lat: position.coords.latitude,
            lon: position.coords.longitude
        };

        $("gpsValue").textContent = "ON";

        if (currentMarker) {
            currentMarker.setLatLng([currentPosition.lat, currentPosition.lon]);
        } else {
            currentMarker = L.marker([
                currentPosition.lat,
                currentPosition.lon
            ]).addTo(map).bindPopup("Your current location");
        }

        if (!destinationPosition) {
            map.setView([currentPosition.lat, currentPosition.lon], 15);
        }

        $("shareBtn").disabled = false;
        $("guardianShareBtn").disabled = false;
        $("copyLocationBtn").disabled = false;

        trackingStatus(
            "GPS active. Accuracy: approximately " +
            Math.round(position.coords.accuracy) + " metres."
        );

        if (destinationPosition) {
            const remaining = distanceKm(currentPosition, destinationPosition);
            if (remaining < 0.1) {
                $("distanceValue").textContent = "Arrived";
                $("etaValue").textContent = "0 min";
            }
            drawRoute();
        }
    }

    function locationError(error) {
        $("gpsValue").textContent = "ERROR";

        const messages = {
            1: "Location permission denied. Enable location access in browser settings.",
            2: "Unable to determine your location.",
            3: "GPS request timed out. Try again."
        };

        trackingStatus(messages[error.code] || "GPS error.");
    }

    function startTracking() {
        if (!navigator.geolocation) {
            status("Your browser does not support GPS location.");
            return false;
        }

        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
        }

        watchId = navigator.geolocation.watchPosition(
            updateLocation,
            locationError,
            {
                enableHighAccuracy: true,
                maximumAge: 5000,
                timeout: 20000
            }
        );

        return true;
    }

    function stopTracking() {
        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
            watchId = null;
        }

        journeyActive = false;
        $("gpsValue").textContent = "OFF";
        $("stopBtn").disabled = true;
        $("startBtn").disabled = false;

        trackingStatus("Journey ended. GPS tracking stopped.");
        status("Your journey has ended on this device.");
    }

    $("journeyForm").addEventListener("submit", async event => {
        event.preventDefault();

        const destination = $("destination").value.trim();

        if (!destination) {
            status("Please enter your destination.");
            return;
        }

        $("startBtn").disabled = true;
        status("Finding your destination...");

        try {
            destinationPosition = await geocodeDestination(destination);

            if (destinationMarker) map.removeLayer(destinationMarker);

            destinationMarker = L.marker([
                destinationPosition.lat,
                destinationPosition.lon
            ]).addTo(map).bindPopup("Your destination");

            $("destinationLabel").textContent = destinationPosition.name;
            $("vehicleLabel").textContent = $("vehicle").value.trim() || "Not provided";
            $("driverLabel").textContent = $("driver").value.trim() || "Not provided";

            if (!startTracking()) {
                $("startBtn").disabled = false;
                return;
            }

            journeyActive = true;
            $("stopBtn").disabled = false;

            status("Destination found. Waiting for GPS location...");
            trackingStatus("Starting GPS tracking...");

        } catch (error) {
            status(error.message || "Unable to start your journey.");
            $("startBtn").disabled = false;
        }
    });

    function makeJourneyMessage() {
        if (!currentPosition || !destinationPosition) {
            return null;
        }

        const locationUrl =
            "https://www.google.com/maps?q=" +
            currentPosition.lat + "," + currentPosition.lon;

        return [
            "VELKORAN SAFE RIDE",
            "I am sharing my journey details with you.",
            "Destination: " + destinationPosition.name,
            "Current location: " + locationUrl,
            "Vehicle: " + ($("vehicle").value.trim() || "Not provided"),
            "Driver: " + ($("driver").value.trim() || "Not provided"),
            "This is a location snapshot, not continuous live tracking."
        ].join("\n");
    }

    async function shareJourney() {
        const message = makeJourneyMessage();

        if (!message) {
            status("Wait until GPS location is available.");
            return;
        }

        if (navigator.share) {
            try {
                await navigator.share({
                    title: "VELKORAN Safe Ride",
                    text: message
                });
            } catch (error) {
                if (error.name !== "AbortError") {
                    status("Unable to open the sharing menu.");
                }
            }
        } else {
            window.open(
                "https://wa.me/?text=" + encodeURIComponent(message),
                "_blank",
                "noopener,noreferrer"
            );
        }
    }

    $("shareBtn").addEventListener("click", shareJourney);
    $("guardianShareBtn").addEventListener("click", shareJourney);

    $("copyLocationBtn").addEventListener("click", async () => {
        if (!currentPosition) return;

        const url =
            "https://www.google.com/maps?q=" +
            currentPosition.lat + "," + currentPosition.lon;

        try {
            await navigator.clipboard.writeText(url);
            status("Current location link copied.");
        } catch (error) {
            status("Could not copy the location. Please check clipboard permissions.");
        }
    });

    $("stopBtn").addEventListener("click", () => {
        if (confirm("Are you sure you want to end this journey?")) {
            stopTracking();
        }
    });

    window.addEventListener("pagehide", () => {
        if (watchId !== null) {
            navigator.geolocation.clearWatch(watchId);
        }
    });

})();
</script>

</body>
</html>
