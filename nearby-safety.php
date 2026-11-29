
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
    <title>Nearby Safety | VELKORAN</title>

    <link rel="stylesheet" href="style.css">
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
        crossorigin=""
    >

    <style>
        :root {
            --ns-dark: #274245;
            --ns-deep: #1b3032;
            --ns-cream: #DFD6AE;
            --ns-glass: rgba(255,255,255,.075);
            --ns-border: rgba(223,214,174,.2);
        }

        body {
            background: var(--ns-dark);
            color: var(--ns-cream);
        }

        .ns-page {
            width: min(1200px, 92%);
            margin: 0 auto;
            padding: 55px 0 80px;
        }

        .ns-heading {
            margin-bottom: 28px;
        }

        .ns-heading h1 {
            font-size: clamp(2rem, 5vw, 3.6rem);
            margin-bottom: 12px;
        }

        .ns-heading p {
            max-width: 680px;
            line-height: 1.7;
            opacity: .8;
        }

        .ns-panel {
            background: var(--ns-glass);
            border: 1px solid var(--ns-border);
            border-radius: 22px;
            padding: 22px;
            backdrop-filter: blur(18px);
            margin-bottom: 22px;
        }

        .ns-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .ns-button {
            border: 1px solid var(--ns-border);
            background: rgba(255,255,255,.07);
            color: var(--ns-cream);
            padding: 12px 17px;
            border-radius: 12px;
            cursor: pointer;
            font-weight: 600;
            transition: .2s ease;
        }

        .ns-button:hover,
        .ns-button.active {
            background: var(--ns-cream);
            color: var(--ns-deep);
            transform: translateY(-2px);
        }

        .ns-primary {
            background: var(--ns-cream);
            color: var(--ns-deep);
        }

        .ns-status {
            margin-top: 15px;
            font-size: .92rem;
            opacity: .85;
            line-height: 1.6;
        }

        .ns-map {
            width: 100%;
            height: 460px;
            border-radius: 17px;
            overflow: hidden;
            background: #d9dfd7;
            z-index: 1;
        }

        .ns-results-header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
            margin-bottom: 16px;
        }

        .ns-results {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(245px, 1fr));
            gap: 14px;
        }

        .ns-result {
            border: 1px solid var(--ns-border);
            background: rgba(255,255,255,.055);
            border-radius: 16px;
            padding: 17px;
            transition: .2s ease;
        }

        .ns-result:hover {
            transform: translateY(-3px);
            background: rgba(255,255,255,.1);
        }

        .ns-result h3 {
            font-size: 1.05rem;
            margin: 0 0 9px;
            overflow-wrap: anywhere;
        }

        .ns-result p {
            font-size: .88rem;
            line-height: 1.5;
            opacity: .78;
            margin: 5px 0;
        }

        .ns-directions {
            display: inline-block;
            margin-top: 12px;
            color: var(--ns-cream);
            text-decoration: underline;
            font-weight: 600;
        }

        .ns-empty {
            padding: 22px;
            border: 1px dashed var(--ns-border);
            border-radius: 14px;
            opacity: .8;
            grid-column: 1 / -1;
            line-height: 1.6;
        }

        .ns-note {
            font-size: .85rem;
            opacity: .7;
            line-height: 1.6;
            margin-top: 18px;
        }

        .leaflet-popup-content-wrapper,
        .leaflet-popup-tip {
            background: #f5f0dc;
            color: #243b3d;
        }

        @media(max-width:600px) {
            .ns-page { padding-top: 35px; }
            .ns-panel { padding: 15px; }
            .ns-map { height: 360px; }
            .ns-button { flex: 1 1 42%; }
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
            <a href="nearby-safety.php" aria-current="page">Nearby Safety</a>
            <a href="live-map.php">Live Map</a>
        </nav>
    </div>
</header>

<main class="ns-page">

    <section class="ns-heading">
        <p>VELKORAN SAFETY NETWORK</p>
        <h1>Nearby Safety <span>Finder</span></h1>
        <p>
            Find nearby police stations, hospitals, pharmacies, fire stations
            and clinics using your device's location.
        </p>
    </section>

    <section class="ns-panel">
        <div class="ns-toolbar">
            <button class="ns-button ns-primary" id="locateBtn" type="button">
                <span>◎</span> Use My Location
            </button>

            <button class="ns-button active" data-category="all" type="button">
                All
            </button>
            <button class="ns-button" data-category="police" type="button">
                Police
            </button>
            <button class="ns-button" data-category="hospital" type="button">
                Hospitals
            </button>
            <button class="ns-button" data-category="pharmacy" type="button">
                Pharmacies
            </button>
            <button class="ns-button" data-category="fire" type="button">
                Fire Stations
            </button>
            <button class="ns-button" data-category="clinic" type="button">
                Clinics
            </button>
        </div>

        <div class="ns-status" id="status" role="status" aria-live="polite">
            Select "Use My Location" to find nearby safety services.
            Your location is requested only after you press the button.
        </div>
    </section>

    <section class="ns-panel">
        <div class="ns-results-header">
            <h2>Safety Map</h2>
            <span id="resultCount">0 places found</span>
        </div>
        <div id="safetyMap" class="ns-map" aria-label="Map showing nearby safety services"></div>
        <p class="ns-note">
            Map data © OpenStreetMap contributors. Nearby places are sourced
            from OpenStreetMap data and may be incomplete or outdated.
            This is a street map, not a satellite map.
        </p>
    </section>

    <section class="ns-panel">
        <div class="ns-results-header">
            <h2>Nearby Services</h2>
            <span id="filterLabel">Showing all categories</span>
        </div>

        <div class="ns-results" id="results">
            <div class="ns-empty">
                Your nearby safety services will appear here after you share
                your location.
            </div>
        </div>
    </section>

    <p class="ns-note">
        VELKORAN is a safety-information tool. Always contact the relevant
        emergency service directly when urgent help is needed. In India,
        call 112 for emergency assistance. Do not rely solely on this map
        for emergency response.
    </p>

</main>

<script
    src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
    integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
    crossorigin=""
></script>

<script>
(() => {
    "use strict";

    const statusBox = document.getElementById("status");
    const resultsBox = document.getElementById("results");
    const countBox = document.getElementById("resultCount");
    const filterLabel = document.getElementById("filterLabel");
    const locateBtn = document.getElementById("locateBtn");

    const categoryNames = {
        police: "Police Station",
        hospital: "Hospital",
        pharmacy: "Pharmacy",
        fire: "Fire Station",
        clinic: "Clinic"
    };

    let userLocation = null;
    let places = [];
    let activeCategory = "all";
    let markerLayer = null;
    let userMarker = null;

    const map = L.map("safetyMap").setView([20.5937, 78.9629], 5);

    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

    markerLayer = L.layerGroup().addTo(map);

    function setStatus(message) {
        statusBox.textContent = message;
    }

    function distanceKm(lat1, lon1, lat2, lon2) {
        const rad = value => value * Math.PI / 180;
        const dLat = rad(lat2 - lat1);
        const dLon = rad(lon2 - lon1);

        const a =
            Math.sin(dLat / 2) ** 2 +
            Math.cos(rad(lat1)) *
            Math.cos(rad(lat2)) *
            Math.sin(dLon / 2) ** 2;

        return 6371 * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
    }

    function getCategory(tags) {
        if (tags.amenity === "police") return "police";
        if (tags.amenity === "hospital") return "hospital";
        if (tags.amenity === "pharmacy") return "pharmacy";
        if (tags.amenity === "fire_station") return "fire";
        if (["clinic", "doctors"].includes(tags.amenity)) return "clinic";
        return null;
    }

    function getName(tags, category) {
        return tags.name || tags["name:en"] || categoryNames[category];
    }

    function createPlaceElement(place) {
        const card = document.createElement("article");
        card.className = "ns-result";

        const heading = document.createElement("h3");
        heading.textContent = getName(place.tags, place.category);

        const category = document.createElement("p");
        category.textContent = categoryNames[place.category];

        const distance = document.createElement("p");
        distance.textContent = place.distance.toFixed(2) + " km away";

        const address = document.createElement("p");
        const addressParts = [
            place.tags["addr:street"],
            place.tags["addr:city"],
            place.tags["addr:postcode"]
        ].filter(Boolean);

        address.textContent = addressParts.length
            ? addressParts.join(", ")
            : "Address not available in map data";

        const directions = document.createElement("a");
        directions.className = "ns-directions";
        directions.textContent = "Get Directions →";
        directions.href =
            "https://www.google.com/maps/dir/?api=1&destination=" +
            encodeURIComponent(place.lat + "," + place.lon);
        directions.target = "_blank";
        directions.rel = "noopener noreferrer";

        card.append(heading, category, distance, address, directions);
        return card;
    }

    function renderPlaces() {
        const visible = activeCategory === "all"
            ? places
            : places.filter(place => place.category === activeCategory);

        resultsBox.replaceChildren();
        markerLayer.clearLayers();

        if (userLocation) {
            if (userMarker) map.removeLayer(userMarker);

            userMarker = L.marker([
                userLocation.lat,
                userLocation.lon
            ]).addTo(map).bindPopup("Your current location");
        }

        visible.forEach(place => {
            const marker = L.marker([place.lat, place.lon]);

            const popup = document.createElement("div");
            const name = document.createElement("strong");
            name.textContent = getName(place.tags, place.category);

            const type = document.createElement("p");
            type.textContent = categoryNames[place.category];

            popup.append(name, type);
            marker.bindPopup(popup);
            marker.addTo(markerLayer);

            resultsBox.appendChild(createPlaceElement(place));
        });

        countBox.textContent =
            visible.length + (visible.length === 1 ? " place found" : " places found");

        filterLabel.textContent = activeCategory === "all"
            ? "Showing all categories"
            : "Showing " + categoryNames[activeCategory] + "s";

        if (!visible.length) {
            const empty = document.createElement("div");
            empty.className = "ns-empty";
            empty.textContent = "No places found in this category within the search area. Try another category or refresh the search.";
            resultsBox.appendChild(empty);
        }
    }

    async function searchNearby() {
        if (!userLocation) {
            setStatus("Please share your location first.");
            return;
        }

        setStatus("Searching OpenStreetMap for nearby safety services...");
        locateBtn.disabled = true;

        const query = `
            [out:json][timeout:25];
            (
              node["amenity"~"^(police|hospital|pharmacy|fire_station|clinic|doctors)$"](around:5000,${userLocation.lat},${userLocation.lon});
              way["amenity"~"^(police|hospital|pharmacy|fire_station|clinic|doctors)$"](around:5000,${userLocation.lat},${userLocation.lon});
              relation["amenity"~"^(police|hospital|pharmacy|fire_station|clinic|doctors)$"](around:5000,${userLocation.lat},${userLocation.lon});
            );
            out center tags;
        `;

        try {
            const response = await fetch(
                "https://overpass-api.de/api/interpreter",
                {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/x-www-form-urlencoded;charset=UTF-8"
                    },
                    body: "data=" + encodeURIComponent(query)
                }
            );

            if (!response.ok) {
                throw new Error("Map data service is temporarily unavailable.");
            }

            const data = await response.json();

            places = (data.elements || [])
                .map(element => {
                    const tags = element.tags || {};
                    const category = getCategory(tags);

                    const lat = element.lat ?? element.center?.lat;
                    const lon = element.lon ?? element.center?.lon;

                    if (!category || !Number.isFinite(lat) || !Number.isFinite(lon)) {
                        return null;
                    }

                    return {
                        lat,
                        lon,
                        tags,
                        category,
                        distance: distanceKm(
                            userLocation.lat,
                            userLocation.lon,
                            lat,
                            lon
                        )
                    };
                })
                .filter(Boolean)
                .sort((a, b) => a.distance - b.distance);

            renderPlaces();

            setStatus(
                places.length
                    ? "Search complete. Found " + places.length +
                      " nearby safety services within approximately 5 km."
                    : "No mapped safety services were found within 5 km. Try again later or use another emergency resource."
            );

            if (places.length) {
                const bounds = L.latLngBounds([
                    [userLocation.lat, userLocation.lon],
                    ...places.map(place => [place.lat, place.lon])
                ]);
                map.fitBounds(bounds, { padding: [35, 35], maxZoom: 15 });
            }

        } catch (error) {
            console.error(error);
            setStatus(
                "Unable to retrieve nearby places right now. Please check your internet connection and try again."
            );
        } finally {
            locateBtn.disabled = false;
        }
    }

    locateBtn.addEventListener("click", () => {
        if (!navigator.geolocation) {
            setStatus("Your browser does not support location services.");
            return;
        }

        locateBtn.disabled = true;
        setStatus("Requesting your location. Please allow location access.");

        navigator.geolocation.getCurrentPosition(
            position => {
                userLocation = {
                    lat: position.coords.latitude,
                    lon: position.coords.longitude
                };

                map.setView(
                    [userLocation.lat, userLocation.lon],
                    14
                );

                if (userMarker) map.removeLayer(userMarker);

                userMarker = L.marker([
                    userLocation.lat,
                    userLocation.lon
                ]).addTo(map).bindPopup("Your current location").openPopup();

                searchNearby();
            },
            error => {
                locateBtn.disabled = false;

                const messages = {
                    1: "Location permission was denied. Allow location access in your browser settings.",
                    2: "Your location could not be determined. Try again in an area with better GPS reception.",
                    3: "Location request timed out. Please try again."
                };

                setStatus(messages[error.code] || "Unable to access your location.");
            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 30000
            }
        );
    });

    document.querySelectorAll("[data-category]").forEach(button => {
        button.addEventListener("click", () => {
            activeCategory = button.dataset.category;

            document.querySelectorAll("[data-category]").forEach(item => {
                item.classList.toggle("active", item === button);
            });

            renderPlaces();
        });
    });
})();
</script>

</body>
</html>
