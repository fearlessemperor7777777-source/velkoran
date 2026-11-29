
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
<title>Live Satellite Map | VELKORAN</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet"
 href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
 integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
 crossorigin="">

<style>
:root {
    --lm-dark:#274245;
    --lm-deep:#1b3032;
    --lm-cream:#DFD6AE;
    --lm-glass:rgba(255,255,255,.07);
    --lm-border:rgba(223,214,174,.2);
}
body {background:var(--lm-dark);color:var(--lm-cream)}
.lm-page {width:min(1200px,93%);margin:auto;padding:45px 0 75px}
.lm-heading {margin-bottom:25px}
.lm-heading h1 {font-size:clamp(2rem,5vw,3.5rem);margin:9px 0}
.lm-heading p {max-width:720px;line-height:1.7;opacity:.8}
.lm-panel {
    background:var(--lm-glass);
    border:1px solid var(--lm-border);
    border-radius:20px;padding:20px;margin-bottom:20px;
    backdrop-filter:blur(18px)
}
.lm-controls {display:flex;flex-wrap:wrap;gap:10px;align-items:center}
.lm-input {
    flex:1 1 230px;min-width:0;padding:13px 15px;
    border-radius:11px;border:1px solid var(--lm-border);
    background:rgba(255,255,255,.07);color:var(--lm-cream);
    font:inherit;outline:none
}
.lm-input::placeholder {color:rgba(223,214,174,.6)}
.lm-btn {
    padding:12px 16px;border-radius:11px;
    border:1px solid var(--lm-border);
    background:rgba(255,255,255,.07);
    color:var(--lm-cream);font-weight:650;cursor:pointer;
    transition:.2s
}
.lm-btn:hover,.lm-btn.active {
    background:var(--lm-cream);color:var(--lm-deep);
    transform:translateY(-2px)
}
.lm-btn:disabled {opacity:.5;cursor:not-allowed}
.lm-map {
    width:100%;height:560px;border-radius:16px;
    overflow:hidden;background:#d7ded8
}
.lm-status {margin-top:13px;line-height:1.6;font-size:.9rem;opacity:.85}
.lm-info {
    display:grid;grid-template-columns:repeat(3,1fr);
    gap:12px;margin-top:18px
}
.lm-info-card {
    padding:16px;border:1px solid var(--lm-border);
    background:rgba(255,255,255,.04);border-radius:14px;
    min-width:0
}
.lm-info-card strong {display:block;font-size:1.05rem;overflow-wrap:anywhere}
.lm-info-card span {display:block;font-size:.78rem;opacity:.7;margin-bottom:7px}
.lm-note {font-size:.83rem;opacity:.7;line-height:1.7;margin-top:15px}
@media(max-width:650px) {
    .lm-page {padding-top:30px}
    .lm-panel {padding:14px}
    .lm-map {height:430px}
    .lm-info {grid-template-columns:1fr}
    .lm-btn {flex:1 1 40%}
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
            <a href="safe-ride.php">Safe Ride</a>
            <a href="live-map.php" aria-current="page">Live Map</a>
        </nav>
    </div>
</header>

<main class="lm-page">

    <section class="lm-heading">
        <p>VELKORAN LOCATION INTELLIGENCE</p>
        <h1>Live <span>Satellite Map</span></h1>
        <p>
            View map imagery, locate your current position, search for
            destinations and share your coordinates.
        </p>
    </section>

    <section class="lm-panel">
        <div class="lm-controls">
            <input
                class="lm-input"
                id="searchInput"
                type="search"
                placeholder="Search a place, city or address"
                aria-label="Search for a place"
            >
            <button class="lm-btn active" id="searchBtn" type="button">
                Search
            </button>
            <button class="lm-btn" id="locateBtn" type="button">
                ◎ My Location
            </button>
        </div>

        <div class="lm-controls" style="margin-top:14px">
            <button class="lm-btn active" id="streetBtn" type="button">
                Street Map
            </button>
            <button class="lm-btn" id="satelliteBtn" type="button">
                Satellite View
            </button>
            <button class="lm-btn" id="shareBtn" type="button" disabled>
                Share Location
            </button>
            <button class="lm-btn" id="copyBtn" type="button" disabled>
                Copy Coordinates
            </button>
        </div>

        <div class="lm-status" id="status" role="status" aria-live="polite">
            Choose a map layer or press My Location to view your current position.
        </div>
    </section>

    <section class="lm-panel">
        <h2>Interactive Map</h2>
        <div id="liveMap" class="lm-map"
             aria-label="Interactive satellite and street map"></div>

        <div class="lm-info">
            <div class="lm-info-card">
                <span>LATITUDE</span>
                <strong id="latitude">Not available</strong>
            </div>
            <div class="lm-info-card">
                <span>LONGITUDE</span>
                <strong id="longitude">Not available</strong>
            </div>
            <div class="lm-info-card">
                <span>GPS ACCURACY</span>
                <strong id="accuracy">Not available</strong>
            </div>
        </div>

        <p class="lm-note">
            Satellite imagery is provided by Esri World Imagery.
            Imagery may not be real-time and can be several months or years old.
            Street-map data is provided by OpenStreetMap contributors.
        </p>
    </section>

    <section class="lm-panel">
        <h2>Location Information</h2>
        <p id="placeInfo" class="lm-status">
            No location selected yet.
        </p>
        <div class="lm-controls">
            <button class="lm-btn" id="directionsBtn" type="button" disabled>
                Open Directions
            </button>
            <button class="lm-btn" id="clearBtn" type="button">
                Clear Search Marker
            </button>
        </div>
    </section>

    <p class="lm-note">
        Location access is requested only when you press My Location.
        GPS updates continue only while this page is open and permission
        remains available. VELKORAN does not automatically send your
        location to police or emergency services.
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

    const statusBox = $("status");
    let currentLocation = null;
    let currentMarker = null;
    let searchMarker = null;
    let watchId = null;

    const map = L.map("liveMap").setView([20.5937, 78.9629], 5);

    // Standard street map layer.
    const streetLayer = L.tileLayer(
        "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
        {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }
    );

    // Satellite imagery layer.
    const satelliteLayer = L.tileLayer(
        "https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}",
        {
            maxZoom: 19,
            attribution: 'Imagery &copy; Esri, Maxar, Earthstar Geographics, and the GIS User Community'
        }
    );

    streetLayer.addTo(map);

    function setStatus(message) {
        statusBox.textContent = message;
    }

    function setLayer(layer, button) {
        if (map.hasLayer(streetLayer)) map.removeLayer(streetLayer);
        if (map.hasLayer(satelliteLayer)) map.removeLayer(satelliteLayer);

        layer.addTo(map);

        $("streetBtn").classList.toggle("active", button === $("streetBtn"));
        $("satelliteBtn").classList.toggle("active", button === $("satelliteBtn"));

        setStatus(
            button === $("satelliteBtn")
                ? "Satellite imagery layer selected."
                : "Street map layer selected."
        );
    }

    $("streetBtn").addEventListener("click", () => {
        setLayer(streetLayer, $("streetBtn"));
    });

    $("satelliteBtn").addEventListener("click", () => {
        setLayer(satelliteLayer, $("satelliteBtn"));
    });

    function updateCoordinates(position) {
        currentLocation = {
            lat: position.coords.latitude,
            lon: position.coords.longitude
        };

        $("latitude").textContent = currentLocation.lat.toFixed(6);
        $("longitude").textContent = currentLocation.lon.toFixed(6);
        $("accuracy").textContent =
            Math.round(position.coords.accuracy) + " metres";

        if (currentMarker) {
            currentMarker.setLatLng([
                currentLocation.lat,
                currentLocation.lon
            ]);
        } else {
            currentMarker = L.marker([
                currentLocation.lat,
                currentLocation.lon
            ]).addTo(map).bindPopup("Your current location");
        }

        $("shareBtn").disabled = false;
        $("copyBtn").disabled = false;
        $("directionsBtn").disabled = false;

        setStatus("GPS location updated successfully.");

        $("placeInfo").textContent =
            "Current GPS position: " +
            currentLocation.lat.toFixed(6) + ", " +
            currentLocation.lon.toFixed(6);
    }

    function locationError(error) {
        const messages = {
            1: "Location permission denied. Enable location access in your browser.",
            2: "Unable to determine your location. Try again outdoors.",
            3: "GPS request timed out. Please try again."
        };

        setStatus(messages[error.code] || "Unable to access GPS location.");
    }

    function startLocationTracking() {
        if (!navigator.geolocation) {
            setStatus("Your browser does not support GPS.");
            return;
        }

        setStatus("Requesting your GPS location...");

        navigator.geolocation.getCurrentPosition(
            position => {
                updateCoordinates(position);
                map.setView([
                    currentLocation.lat,
                    currentLocation.lon
                ], 16);

                // Keep location updated while the page remains open.
                if (watchId !== null) {
                    navigator.geolocation.clearWatch(watchId);
                }

                watchId = navigator.geolocation.watchPosition(
                    updateCoordinates,
                    locationError,
                    {
                        enableHighAccuracy: true,
                        maximumAge: 5000,
                        timeout: 20000
                    }
                );
            },
            locationError,
            {
                enableHighAccuracy: true,
                maximumAge: 5000,
                timeout: 15000
            }
        );
    }

    $("locateBtn").addEventListener("click", startLocationTracking);

    async function searchPlace() {
        const query = $("searchInput").value.trim();

        if (!query) {
            setStatus("Enter a place or address to search.");
            return;
        }

        $("searchBtn").disabled = true;
        setStatus("Searching for your destination...");

        try {
            const url = new URL("https://nominatim.openstreetmap.org/search");
            url.searchParams.set("q", query);
            url.searchParams.set("format", "jsonv2");
            url.searchParams.set("limit", "1");

            const response = await fetch(url.toString(), {
                headers: { "Accept": "application/json" }
            });

            if (!response.ok) throw new Error("Search service unavailable.");

            const results = await response.json();

            if (!results.length) {
                setStatus("No matching location found. Try another search.");
                return;
            }

            const result = results[0];
            const lat = Number(result.lat);
            const lon = Number(result.lon);

            if (!Number.isFinite(lat) || !Number.isFinite(lon)) {
                throw new Error("Invalid location data received.");
            }

            if (searchMarker) map.removeLayer(searchMarker);

            searchMarker = L.marker([lat, lon])
                .addTo(map)
                .bindPopup("Selected location")
                .openPopup();

            map.setView([lat, lon], 15);

            $("placeInfo").textContent = result.display_name;
            $("directionsBtn").disabled = false;

            setStatus("Location found successfully.");

        } catch (error) {
            console.error(error);
            setStatus(error.message || "Unable to search for this location.");
        } finally {
            $("searchBtn").disabled = false;
        }
    }

    $("searchBtn").addEventListener("click", searchPlace);

    $("searchInput").addEventListener("keydown", event => {
        if (event.key === "Enter") searchPlace();
    });

    function getSelectedLocation() {
        if (searchMarker) {
            const position = searchMarker.getLatLng();
            return { lat: position.lat, lon: position.lng };
        }
        return currentLocation;
    }

    $("shareBtn").addEventListener("click", async () => {
        const location = getSelectedLocation();
        if (!location) return;

        const link =
            "https://www.google.com/maps?q=" +
            location.lat + "," + location.lon;

        const message =
            "My VELKORAN location:\n" +
            link + "\n" +
            "Coordinates: " + location.lat + ", " + location.lon;

        if (navigator.share) {
            try {
                await navigator.share({
                    title: "VELKORAN Location",
                    text: message
                });
            } catch (error) {
                if (error.name !== "AbortError") {
                    setStatus("Unable to open sharing options.");
                }
            }
        } else {
            window.open(
                "https://wa.me/?text=" + encodeURIComponent(message),
                "_blank",
                "noopener,noreferrer"
            );
        }
    });

    $("copyBtn").addEventListener("click", async () => {
        const location = getSelectedLocation();
        if (!location) return;

        const coordinates = location.lat + ", " + location.lon;

        try {
            await navigator.clipboard.writeText(coordinates);
            setStatus("Coordinates copied successfully.");
        } catch (error) {
            setStatus("Unable to copy coordinates. Check clipboard permissions.");
        }
    });

    $("directionsBtn").addEventListener("click", () => {
        const location = getSelectedLocation();
        if (!location) return;

        const url =
            "https://www.google.com/maps/dir/?api=1&destination=" +
            encodeURIComponent(location.lat + "," + location.lon);

        window.open(url, "_blank", "noopener,noreferrer");
    });

    $("clearBtn").addEventListener("click", () => {
        if (searchMarker) {
            map.removeLayer(searchMarker);
            searchMarker = null;
            $("placeInfo").textContent = currentLocation
                ? "Showing your current GPS position."
                : "No location selected yet.";
            $("directionsBtn").disabled = !currentLocation;
            setStatus("Search marker cleared.");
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
