
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN - SECURE LOGOUT
|--------------------------------------------------------------------------
| Signs out from Supabase and clears local authentication cookies.
*/

require_once __DIR__ . '/auth.php';

$appSecret = app_env('APP_SECRET');

function logout_redirect(): never
{
    header('Location: login.php?logged_out=1', true, 303);
    exit;
}

function logout_origin_is_valid(): bool
{
    $expectedHost = strtolower(
        (string) ($_SERVER['HTTP_HOST'] ?? '')
    );

    if ($expectedHost === '') {
        return false;
    }

    $origin = $_SERVER['HTTP_ORIGIN'] ?? '';

    if ($origin !== '') {
        $originHost = parse_url($origin, PHP_URL_HOST);

        $originPort = parse_url($origin, PHP_URL_PORT);
        $requestPort = $_SERVER['SERVER_PORT'] ?? null;

        if (!is_string($originHost)) {
            return false;
        }

        $originHost = strtolower($originHost);

        if ($originHost !== strtolower(
            preg_replace('/:\d+$/', '', $expectedHost)
        )) {
            return false;
        }

        if (
            $originPort !== null &&
            $requestPort !== null &&
            (int) $originPort !== (int) $requestPort &&
            !(
                (int) $originPort === 443 &&
                (int) $requestPort === 80
            )
        ) {
            return false;
        }

        return true;
    }

    $referer = $_SERVER['HTTP_REFERER'] ?? '';

    if ($referer === '') {
        return false;
    }

    $refererHost = parse_url($referer, PHP_URL_HOST);

    return is_string($refererHost) &&
        strtolower($refererHost) ===
        strtolower(preg_replace('/:\d+$/', '', $expectedHost));
}

function logout_token_valid(
    string $token,
    string $secret
): bool {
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

    $issuedAt = (int) $timestamp;

    if (
        $issuedAt > time() ||
        time() - $issuedAt > 1800
    ) {
        return false;
    }

    $payload = $timestamp . '.' . $random;

    $expected = hash_hmac(
        'sha256',
        $payload,
        $secret
    );

    return hash_equals($expected, $signature);
}

/**
 * Sign out from Supabase using the current access token.
 */
function logout_supabase_session(): void
{
    $token = auth_access_token();

    if (
        $token === null ||
        !supabase_configured() ||
        !extension_loaded('curl')
    ) {
        return;
    }

    $curl = curl_init(
        SUPABASE_URL . '/auth/v1/logout?scope=global'
    );

    if ($curl === false) {
        error_log('VELKORAN: Could not initialize logout request.');
        return;
    }

    curl_setopt_array($curl, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'apikey: ' . SUPABASE_PUBLISHABLE_KEY,
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json'
        ],
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 10,
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_SSL_VERIFYHOST => 2
    ]);

    $response = curl_exec($curl);
    $status = (int) curl_getinfo(
        $curl,
        CURLINFO_HTTP_CODE
    );

    if ($response === false || $status < 200 || $status >= 300) {
        error_log('VELKORAN: Supabase session revocation failed.');
    }

    curl_close($curl);
}

/*
|--------------------------------------------------------------------------
| POST REQUEST
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if ($appSecret === '') {
        http_response_code(503);
        exit('Logout service is not configured.');
    }

    if (!logout_origin_is_valid()) {
        http_response_code(403);
        exit('Invalid request origin.');
    }

    $submittedToken = (string) (
        $_POST['logout_token'] ?? ''
    );

    if (!logout_token_valid($submittedToken, $appSecret)) {
        http_response_code(403);
        exit('Invalid or expired logout request.');
    }

    logout_supabase_session();

    // Always clear local cookies, even if remote logout fails.
    auth_logout_cookies();

    logout_redirect();
}

/*
|--------------------------------------------------------------------------
| GET REQUEST - DISPLAY CONFIRMATION
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    header('Allow: GET, POST');
    exit('Method not allowed.');
}

if ($appSecret === '') {
    http_response_code(503);
    exit('Logout service is not configured.');
}

$payload = time() . '.' . bin2hex(random_bytes(24));

$signature = hash_hmac(
    'sha256',
    $payload,
    $appSecret
);

$logoutToken = $payload . '.' . $signature;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#090909">

    <title>Sign Out | VELKORAN</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="auth-page">
    <section class="auth-card">

        <a href="index.php" class="auth-logo">
            VELKORAN<span>.</span>
        </a>

        <p class="section-label">SECURE ACCOUNT ACCESS</p>

        <h1>Sign Out?</h1>

        <p>
            Are you sure you want to sign out of your VELKORAN account?
        </p>

        <form method="POST" action="logout.php">

            <input
                type="hidden"
                name="logout_token"
                value="<?= htmlspecialchars(
                    $logoutToken,
                    ENT_QUOTES,
                    'UTF-8'
                ) ?>"
            >

            <button
                type="submit"
                class="btn btn-primary"
            >
                YES, SIGN OUT
            </button>

        </form>

        <p class="auth-footer">
            <a href="index.php">Return to Home</a>
        </p>

    </section>
</main>

</body>
</html>
