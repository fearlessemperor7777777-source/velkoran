
<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';

$message = '';
$messageType = '';
$submitted = false;

$appSecret = app_env('APP_SECRET');

function sos_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function sos_make_token(string $secret): string
{
    $payload = time() . '.' . bin2hex(random_bytes(24));

    return $payload . '.' .
        hash_hmac('sha256', $payload, $secret);
}

function sos_check_token(string $token, string $secret): bool
{
    $parts = explode('.', $token);

    if (count($parts) !== 3) {
        return false;
    }

    [$timestamp, $random, $signature] = $parts;

    if (
        !ctype_digit($timestamp) ||
        !preg_match('/^[a-f0-9]{48}$/', $random) ||
        !preg_match('/^[a-f0-9]{64}$/', $signature)
    ) {
        return false;
    }

    $issued = (int) $timestamp;

    if ($issued > time() || time() - $issued > 1800) {
        return false;
    }

    $payload = $timestamp . '.' . $random;

    return hash_equals(
        hash_hmac('sha256', $payload, $secret),
        $signature
    );
}

function sos_access_token(): ?string
{
    $token = $_COOKIE['velkoran_access_token'] ?? '';

    return is_string($token) && $token !== ''
        ? $token
        : null;
}

function sos_supabase_request(
    array $record,
    ?string $userToken
): array {
    if (!supabase_configured() || !extension_loaded('curl')) {
        return ['success' => false, 'status' => 0];
    }

    $url = SUPABASE_URL . '/rest/v1/sos_alerts';

    $authorization = $userToken !== null
        ? $userToken
        : SUPABASE_PUBLISHABLE_KEY;

    $curl = curl_init($url);

    if ($curl === false) {
        return ['success' => false, 'status' => 0];
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode(
            $record,
            JSON_THROW_ON_ERROR
        ),
        CURLOPT_HTTPHEADER => [
            'apikey: ' . SUPABASE_PUBLISHABLE_KEY,
            'Authorization: Bearer ' . $authorization,
            'Content-Type: application/json',
            'Accept: application/json',
            'Prefer: return=minimal'
        ],
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($curl);
    $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);

    if ($response === false) {
        error_log('VELKORAN: SOS submission request failed.');
    }

    curl_close($curl);

    return [
        'success' => $response !== false &&
            $status >= 200 &&
            $status < 300,
        'status' => $status
    ];
}

$name = '';
$phone = '';
$emergencyType = '';
$description = '';
$contact = '';
$latitude = '';
$longitude = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim((string) ($_POST['full_name'] ?? ''));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $emergencyType = trim((string) ($_POST['emergency_type'] ?? ''));
    $description = trim((string) ($_POST['description'] ?? ''));
    $contact = trim((string) ($_POST['emergency_contact'] ?? ''));

    $latitude = trim((string) ($_POST['latitude'] ?? ''));
    $longitude = trim((string) ($_POST['longitude'] ?? ''));

    $formToken = (string) ($_POST['form_token'] ?? '');

    if ($appSecret === '') {
        $message = 'SOS service is not configured.';
        $messageType = 'error';

    } elseif (!sos_check_token($formToken, $appSecret)) {
        $message = 'Your form has expired. Refresh and try again.';
        $messageType = 'error';

    } elseif (!supabase_configured() || !extension_loaded('curl')) {
        $message = 'SOS service is temporarily unavailable.';
        $messageType = 'error';

    } elseif ($name === '' || strlen($name) > 100) {
        $message = 'Please enter your full name.';
        $messageType = 'error';

    } elseif (!preg_match('/^\+?[0-9\s()-]{7,20}$/', $phone)) {
        $message = 'Please enter a valid phone number.';
        $messageType = 'error';

    } elseif (!in_array($emergencyType, [
        'Personal Safety',
        'Medical Emergency',
        'Accident',
        'Harassment',
        'Fire',
        'Other'
    ], true)) {
        $message = 'Please select an emergency type.';
        $messageType = 'error';

    } elseif (strlen($description) > 1000 || strlen($contact) > 100) {
        $message = 'Please shorten the entered details.';
        $messageType = 'error';

    } else {

        $lat = filter_var($latitude, FILTER_VALIDATE_FLOAT);
        $lng = filter_var($longitude, FILTER_VALIDATE_FLOAT);

        $locationAvailable = (
            $lat !== false &&
            $lng !== false &&
            $lat >= -90 &&
            $lat <= 90 &&
            $lng >= -180 &&
            $lng <= 180
        );

        if (!$locationAvailable) {
            $lat = null;
            $lng = null;
        }

        $record = [
            'user_name' => $name,
            'phone' => $phone,
            'message' => $description,
            'latitude' => $lat,
            'longitude' => $lng,
            'location_available' => $locationAvailable,
            'status' => 'NEW'
        ];

        /*
         * The optional emergency contact and emergency category
         * are included in the message until their database columns
         * are confirmed.
         */
        $record['message'] =
            "Emergency type: {$emergencyType}\n" .
            "Emergency contact: " . ($contact ?: 'Not provided') .
            "\nDetails: " . ($description ?: 'No description provided');

        /*
         * Attach the authenticated user ID only after verifying
         * the user's Supabase access token.
         */
        $userToken = sos_access_token();

        if ($userToken !== null) {
            $verify = curl_init(SUPABASE_URL . '/auth/v1/user');

            if ($verify !== false) {
                curl_setopt_array($verify, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPGET => true,
                    CURLOPT_HTTPHEADER => [
                        'apikey: ' . SUPABASE_PUBLISHABLE_KEY,
                        'Authorization: Bearer ' . $userToken
                    ],
                    CURLOPT_CONNECTTIMEOUT => 5,
                    CURLOPT_TIMEOUT => 10,
                    CURLOPT_SSL_VERIFYPEER => true,
                    CURLOPT_SSL_VERIFYHOST => 2
                ]);

                $userResponse = curl_exec($verify);
                $userStatus = (int) curl_getinfo(
                    $verify,
                    CURLINFO_HTTP_CODE
                );

                curl_close($verify);

                $verifiedUser = $userResponse !== false
                    ? json_decode($userResponse, true)
                    : null;

                if (
                    $userStatus === 200 &&
                    is_array($verifiedUser) &&
                    !empty($verifiedUser['id'])
                ) {
                    $record['user_id'] = $verifiedUser['id'];
                } else {
                    $userToken = null;
                }
            } else {
                $userToken = null;
            }
        }

        $result = sos_supabase_request($record, $userToken);

        if ($result['success']) {
            $submitted = true;
            $message = 'Your SOS alert has been submitted to VELKORAN.';
            $messageType = 'success';

            $name = '';
            $phone = '';
            $description = '';
            $contact = '';
        } else {
            error_log(
                'VELKORAN: SOS database returned HTTP ' .
                $result['status']
            );

            $message = 'Your alert could not be saved. Please try again or use your local emergency services directly.';
            $messageType = 'error';
        }
    }
}

$formToken = $appSecret !== ''
    ? sos_make_token($appSecret)
    : '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#274245">

    <title>Emergency SOS | VELKORAN</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="style.css">

    <style>
        .sos-page {
            width: min(1050px, calc(100% - 36px));
            margin: auto;
            padding: 75px 0 100px;
        }

        .sos-heading {
            text-align: center;
            margin-bottom: 40px;
        }

        .sos-heading h1 {
            font-size: clamp(36px, 6vw, 58px);
            margin: 18px 0;
            letter-spacing: -2px;
        }

        .sos-heading h1 span {
            color: var(--cream);
        }

        .sos-heading p {
            max-width: 600px;
            margin: auto;
            color: var(--muted);
            font-size: 13px;
        }

        .sos-layout {
            display: grid;
            grid-template-columns: .75fr 1.25fr;
            gap: 22px;
            align-items: start;
        }

        .sos-info,
        .sos-form-card {
            border: 1px solid var(--glass-border);
            border-radius: 25px;
            background: rgba(255,255,255,.055);
            backdrop-filter: blur(24px);
            padding: 28px;
        }

        .sos-info h2 {
            color: var(--cream);
            font-size: 20px;
            margin-bottom: 12px;
        }

        .sos-info p {
            color: var(--muted);
            font-size: 12px;
            line-height: 1.9;
        }

        .sos-emergency-number {
            display: block;
            padding: 15px 0;
            border-bottom: 1px solid var(--glass-border);
        }

        .sos-emergency-number strong {
            display: block;
            color: var(--cream);
            font-size: 24px;
        }

        .sos-emergency-number span {
            color: var(--muted);
            font-size: 11px;
        }

        .sos-form-card h2 {
            font-size: 23px;
            margin-bottom: 7px;
        }

        .sos-form-card > p {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 24px;
        }

        .sos-form label {
            display: block;
            margin: 17px 0 8px;
            color: var(--cream);
            font-size: 11px;
            font-weight: 800;
        }

        .sos-form input,
        .sos-form select,
        .sos-form textarea {
            width: 100%;
            padding: 14px;
            border: 1px solid var(--glass-border);
            border-radius: 11px;
            outline: none;
            color: white;
            background: rgba(10,30,31,.65);
            font-size: 12px;
        }

        .sos-form select option {
            background: #192f31;
        }

        .sos-form input:focus,
        .sos-form select:focus,
        .sos-form textarea:focus {
            border-color: var(--cream);
            box-shadow: 0 0 0 3px rgba(223,214,174,.09);
        }

        .sos-form textarea {
            min-height: 105px;
            resize: vertical;
        }

        .sos-location-panel {
            margin-top: 20px;
            padding: 17px;
            border: 1px solid var(--glass-border);
            border-radius: 14px;
            background: rgba(223,214,174,.055);
        }

        .sos-location-panel strong {
            display: block;
            color: var(--cream);
            font-size: 12px;
        }

        .sos-location-panel p {
            margin-top: 6px;
            color: var(--muted);
            font-size: 10px;
        }

        .sos-location-panel button {
            margin-top: 13px;
            padding: 10px 14px;
            border: 1px solid var(--glass-border);
            border-radius: 9px;
            color: var(--cream);
            background: rgba(255,255,255,.07);
            font-size: 11px;
            font-weight: 700;
        }

        .sos-submit {
            width: 100%;
            margin-top: 25px;
            border: none;
            min-height: 55px;
            border-radius: 12px;
            background: var(--cream);
            color: var(--teal-dark);
            font-weight: 900;
            font-size: 12px;
        }

        .sos-message {
            margin-bottom: 20px;
            padding: 15px;
            border-radius: 12px;
            font-size: 12px;
        }

        .sos-message.success {
            background: rgba(65,160,111,.15);
            border: 1px solid rgba(65,160,111,.4);
            color: #b6ebca;
        }

        .sos-message.error {
            background: rgba(214,111,98,.14);
            border: 1px solid rgba(214,111,98,.4);
            color: #ffd0c8;
        }

        .sos-warning {
            margin-top: 20px;
            padding: 13px;
            border-left: 3px solid var(--cream);
            background: rgba(223,214,174,.06);
            color: var(--muted);
            font-size: 10px;
            line-height: 1.8;
        }

        @media(max-width:750px) {
            .sos-layout {
                grid-template-columns: 1fr;
            }

            .sos-page {
                padding-top: 45px;
            }
        }
    </style>
</head>

<body>

<div class="site-background">
    <div class="background-glow glow-one"></div>
    <div class="background-glow glow-two"></div>
    <div class="background-grid"></div>
</div>

<header class="main-header">
    <div class="nav-container">
        <a href="index.php" class="brand">
            <span class="brand-symbol">V</span>
            <span class="brand-name">VELKORAN<span class="brand-dot">.</span></span>
        </a>

        <a href="index.php" class="nav-register">← Back Home</a>
    </div>
</header>

<main class="sos-page">

    <div class="sos-heading">
        <span class="section-kicker">VELKORAN EMERGENCY SYSTEM</span>
        <h1>Emergency <span>SOS</span></h1>
        <p>
            Provide your emergency details and location
            to submit a safety alert to the VELKORAN platform.
        </p>
    </div>

    <div class="sos-layout">

        <aside class="sos-info">

            <h2>Need immediate help?</h2>

            <p>
                If you are in immediate danger, contact
                your local emergency services directly.
            </p>

            <div class="sos-emergency-number">
                <strong>112</strong>
                <span>India emergency response</span>
            </div>

            <div class="sos-emergency-number">
                <strong>108</strong>
                <span>Ambulance emergency</span>
            </div>

            <div class="sos-emergency-number">
                <strong>101</strong>
                <span>Fire emergency</span>
            </div>

            <div class="sos-emergency-number">
                <strong>100</strong>
                <span>Police emergency</span>
            </div>

            <div class="sos-warning">
                Submitting this form sends an alert to the
                VELKORAN database when the backend is configured.
                It does not automatically call emergency services.
            </div>

        </aside>

        <section class="sos-form-card">

            <h2>Emergency Details</h2>

            <p>Enter the information required for your safety alert.</p>

            <?php if ($message !== ''): ?>
                <div class="sos-message <?= sos_escape($messageType) ?>"
                     role="status">
                    <?= sos_escape($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($submitted): ?>

                <div class="sos-location-panel">
                    <strong>Alert submission completed</strong>
                    <p>
                        Your request was accepted by the VELKORAN
                        database. This does not confirm that an
                        emergency responder has received or acted
                        on the alert.
                    </p>
                </div>

                <a href="index.php" class="secondary-button"
                   style="margin-top:20px">
                    Return Home →
                </a>

            <?php else: ?>

            <form class="sos-form" method="POST" action="sos.php"
                  id="sosForm">

                <input type="hidden" name="form_token"
                       value="<?= sos_escape($formToken) ?>">

                <input type="hidden" name="latitude"
                       id="latitude" value="">

                <input type="hidden" name="longitude"
                       id="longitude" value="">

                <label for="full_name">Full Name *</label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    maxlength="100"
                    placeholder="Enter your full name"
                    required
                    value="<?= sos_escape($name) ?>"
                >

                <label for="phone">Phone Number *</label>
                <input
                    type="tel"
                    id="phone"
                    name="phone"
                    maxlength="20"
                    placeholder="Enter your phone number"
                    required
                    value="<?= sos_escape($phone) ?>"
                >

                <label for="emergency_type">Emergency Type *</label>
                <select id="emergency_type" name="emergency_type" required>
                    <option value="">Select emergency type</option>
                    <?php foreach ([
                        'Personal Safety',
                        'Medical Emergency',
                        'Accident',
                        'Harassment',
                        'Fire',
                        'Other'
                    ] as $type): ?>
                        <option value="<?= sos_escape($type) ?>"
                            <?= $emergencyType === $type ? 'selected' : '' ?>>
                            <?= sos_escape($type) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="description">Emergency Description</label>
                <textarea
                    id="description"
                    name="description"
                    maxlength="1000"
                    placeholder="Briefly explain what happened..."
                ><?= sos_escape($description) ?></textarea>

                <label for="emergency_contact">
                    Emergency Contact (Optional)
                </label>
                <input
                    type="text"
                    id="emergency_contact"
                    name="emergency_contact"
                    maxlength="100"
                    placeholder="Contact name or phone"
                    value="<?= sos_escape($contact) ?>"
                >

                <div class="sos-location-panel">
                    <strong>⌖ Current GPS Location</strong>
                    <p id="locationStatus">
                        Location has not been collected yet.
                    </p>

                    <button type="button" id="getSosLocation">
                        GET MY LOCATION
                    </button>
                </div>

                <button type="submit" class="sos-submit"
                        id="submitSos">
                    REVIEW AND SUBMIT SOS
                </button>

            </form>

            <?php endif; ?>

        </section>

    </div>

</main>

<script>
"use strict";

const locationButton = document.getElementById("getSosLocation");
const locationStatus = document.getElementById("locationStatus");

if (locationButton) {

    locationButton.addEventListener("click", () => {

        if (!navigator.geolocation) {
            locationStatus.textContent =
                "Geolocation is not supported by this browser.";
            return;
        }

        locationButton.disabled = true;
        locationButton.textContent = "GETTING LOCATION...";

        locationStatus.textContent =
            "Please allow location permission.";

        navigator.geolocation.getCurrentPosition(
            position => {

                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                document.getElementById("latitude").value = lat;
                document.getElementById("longitude").value = lng;

                locationStatus.textContent =
                    "Location captured: " +
                    lat.toFixed(6) + ", " +
                    lng.toFixed(6);

                locationButton.textContent = "LOCATION CAPTURED";
                locationButton.disabled = false;

            },
            error => {

                const messages = {
                    1: "Location permission denied.",
                    2: "Location is unavailable.",
                    3: "Location request timed out."
                };

                locationStatus.textContent =
                    messages[error.code] ||
                    "Unable to get your location.";

                locationButton.textContent = "TRY AGAIN";
                locationButton.disabled = false;

            },
            {
                enableHighAccuracy: true,
                timeout: 15000,
                maximumAge: 0
            }
        );

    });

}

const sosForm = document.getElementById("sosForm");

if (sosForm) {
    sosForm.addEventListener("submit", event => {

        const confirmed = window.confirm(
            "Are you sure you want to submit this emergency alert to VELKORAN?"
        );

        if (!confirmed) {
            event.preventDefault();
        }

    });
}
</script>

</body>
</html>
