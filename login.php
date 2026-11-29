
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN - LOGIN
|--------------------------------------------------------------------------
| Authenticates users through Supabase Auth.
| Stores tokens in Secure, HttpOnly cookies.
*/

require_once __DIR__ . '/config.php';

$message = '';
$messageType = '';
$email = '';

function login_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function login_create_token(string $secret): string
{
    $payload = time() . '.' . bin2hex(random_bytes(24));
    $signature = hash_hmac('sha256', $payload, $secret);

    return $payload . '.' . $signature;
}

function login_validate_token(string $token, string $secret): bool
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

    $issuedAt = (int) $timestamp;

    if ($issuedAt > time() || time() - $issuedAt > 1800) {
        return false;
    }

    $payload = $timestamp . '.' . $random;
    $expected = hash_hmac('sha256', $payload, $secret);

    return hash_equals($expected, $signature);
}

$appSecret = app_env('APP_SECRET');
$formToken = '';

if ($appSecret !== '') {
    $formToken = login_create_token($appSecret);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');
    $submittedToken = (string) ($_POST['form_token'] ?? '');

    if ($appSecret === '') {
        $message = 'Login service is not configured.';
        $messageType = 'error';

    } elseif (!login_validate_token($submittedToken, $appSecret)) {
        $message = 'Your form has expired. Refresh the page and try again.';
        $messageType = 'error';

    } elseif (!supabase_configured() || !extension_loaded('curl')) {
        $message = 'Login service is temporarily unavailable.';
        $messageType = 'error';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $message = 'Enter a valid email address and password.';
        $messageType = 'error';

    } else {
        $url = SUPABASE_URL . '/auth/v1/token?grant_type=password';

        $payload = [
            'email' => $email,
            'password' => $password
        ];

        $curl = curl_init($url);

        if ($curl === false) {
            $message = 'Unable to start login.';
            $messageType = 'error';
        } else {
            curl_setopt_array($curl, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => [
                    'apikey: ' . SUPABASE_PUBLISHABLE_KEY,
                    'Content-Type: application/json',
                    'Accept: application/json'
                ],
                CURLOPT_CONNECTTIMEOUT => 5,
                CURLOPT_TIMEOUT => 15,
                CURLOPT_SSL_VERIFYPEER => true,
                CURLOPT_SSL_VERIFYHOST => 2
            ]);

            $response = curl_exec($curl);
            $statusCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);

            if ($response === false) {
                error_log('VELKORAN: Supabase login request failed.');

                $message = 'Unable to contact the login service.';
                $messageType = 'error';
            } else {
                $result = json_decode($response, true);

                if (
                    $statusCode === 200 &&
                    is_array($result) &&
                    !empty($result['access_token']) &&
                    !empty($result['refresh_token']) &&
                    !empty($result['user']['id'])
                ) {
                    $accessToken = (string) $result['access_token'];
                    $refreshToken = (string) $result['refresh_token'];

                    $cookieOptions = [
                        'expires' => time() + max(
                            60,
                            (int) ($result['expires_in'] ?? 3600)
                        ),
                        'path' => '/',
                        'secure' => true,
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ];

                    $accessCookieSet = setcookie(
                        'velkoran_access_token',
                        $accessToken,
                        $cookieOptions
                    );

                    $refreshCookieSet = setcookie(
                        'velkoran_refresh_token',
                        $refreshToken,
                        [
                            'expires' => time() + (60 * 60 * 24 * 30),
                            'path' => '/',
                            'secure' => true,
                            'httponly' => true,
                            'samesite' => 'Lax'
                        ]
                    );

                    if ($accessCookieSet && $refreshCookieSet) {
                        $message = 'Login successful! Your account is authenticated.';
                        $messageType = 'success';
                        $email = '';
                    } else {
                        $message = 'Unable to establish a secure login session.';
                        $messageType = 'error';
                    }
                } else {
                    $message = 'Login failed. Check your email and password, and verify your email if required.';
                    $messageType = 'error';
                }
            }

            curl_close($curl);
        }
    }

    if ($appSecret !== '') {
        $formToken = login_create_token($appSecret);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#090909">

    <title>Login | VELKORAN</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="auth-page">
    <section class="auth-card">

        <a href="index.php" class="auth-logo">
            VELKORAN<span>.</span>
        </a>

        <p class="section-label">YOUR SAFETY NETWORK</p>

        <h1>Welcome Back</h1>

        <p>Sign in to access your VELKORAN account.</p>

        <?php if ($message !== ''): ?>
            <div
                class="auth-message <?= login_escape($messageType) ?>"
                role="status"
            >
                <?= login_escape($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($appSecret === ''): ?>
            <div class="auth-message error">
                Login setup is incomplete. Configure APP_SECRET first.
            </div>
        <?php else: ?>

        <form method="POST" action="login.php" autocomplete="on">

            <input
                type="hidden"
                name="form_token"
                value="<?= login_escape($formToken) ?>"
            >

            <label for="email">Email Address</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Enter your email"
                autocomplete="username"
                maxlength="254"
                value="<?= login_escape($email) ?>"
                required
            >

            <label for="password">Password</label>

            <div class="password-wrapper">
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >

                <button
                    type="button"
                    class="password-toggle"
                    id="togglePassword"
                    aria-label="Show password"
                >
                    SHOW
                </button>
            </div>

            <button type="submit" class="btn btn-primary">
                SIGN IN
            </button>

        </form>

        <?php endif; ?>

        <p class="auth-footer">
            Don't have an account?
            <a href="register.php">Create Account</a>
        </p>

        <a href="index.php" class="auth-back">
            ← Back to Home
        </a>

    </section>
</main>

<script>
const passwordInput = document.getElementById('password');
const toggleButton = document.getElementById('togglePassword');

if (passwordInput && toggleButton) {
    toggleButton.addEventListener('click', () => {
        const showing = passwordInput.type === 'text';

        passwordInput.type = showing ? 'password' : 'text';
        toggleButton.textContent = showing ? 'SHOW' : 'HIDE';

        toggleButton.setAttribute(
            'aria-label',
            showing ? 'Show password' : 'Hide password'
        );
    });
}
</script>

</body>
</html>
