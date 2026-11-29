
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN - USER REGISTRATION
|--------------------------------------------------------------------------
| Creates user accounts through Supabase Auth.
| No service-role key is exposed.
*/

require_once __DIR__ . '/config.php';

$message = '';
$messageType = '';
$fullName = '';
$email = '';
$phone = '';

$appSecret = app_env('APP_SECRET');

function register_escape(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Create a signed, time-limited form token.
 */
function register_create_token(string $secret): string
{
    $payload = time() . '.' . bin2hex(random_bytes(24));

    $signature = hash_hmac('sha256', $payload, $secret);

    return $payload . '.' . $signature;
}

/**
 * Validate the signed form token.
 */
function register_validate_token(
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

    if ($issuedAt > time() || time() - $issuedAt > 1800) {
        return false;
    }

    $payload = $timestamp . '.' . $random;

    $expected = hash_hmac('sha256', $payload, $secret);

    return hash_equals($expected, $signature);
}

$formToken = '';

if ($appSecret !== '') {
    $formToken = register_create_token($appSecret);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirmPassword = (string) ($_POST['confirm_password'] ?? '');
    $submittedToken = (string) ($_POST['form_token'] ?? '');

    if ($appSecret === '') {
        $message = 'Registration is temporarily unavailable. Please try again later.';
        $messageType = 'error';

    } elseif (!register_validate_token($submittedToken, $appSecret)) {
        $message = 'Your form has expired. Please refresh the page and try again.';
        $messageType = 'error';

    } elseif (!supabase_configured()) {
        $message = 'Registration service is not configured.';
        $messageType = 'error';

    } elseif (!extension_loaded('curl')) {
        $message = 'The registration service is temporarily unavailable.';
        $messageType = 'error';

    } elseif ($fullName === '' || strlen($fullName) > 100) {
        $message = 'Please enter a valid name.';
        $messageType = 'error';

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = 'Please enter a valid email address.';
        $messageType = 'error';

    } elseif (
        strlen($email) > 254 ||
        !preg_match('/^\+?[0-9\s()-]{7,20}$/', $phone)
    ) {
        $message = 'Please enter a valid phone number.';
        $messageType = 'error';

    } elseif (strlen($password) < 8) {
        $message = 'Your password must contain at least 8 characters.';
        $messageType = 'error';

    } elseif ($password !== $confirmPassword) {
        $message = 'The passwords do not match.';
        $messageType = 'error';

    } else {
        $url = SUPABASE_URL . '/auth/v1/signup';

        $payload = [
            'email' => $email,
            'password' => $password,
            'data' => [
                'full_name' => $fullName,
                'phone' => $phone
            ]
        ];

        $curl = curl_init($url);

        if ($curl === false) {
            $message = 'Unable to start registration.';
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
            $statusCode = (int) curl_getinfo(
                $curl,
                CURLINFO_HTTP_CODE
            );

            if ($response === false) {
                error_log('VELKORAN: Supabase registration request failed.');

                $message = 'Registration service could not be reached.';
                $messageType = 'error';
            } else {
                $result = json_decode($response, true);

                if (
                    $statusCode >= 200 &&
                    $statusCode < 300 &&
                    is_array($result) &&
                    !empty($result['user']['id'])
                ) {
                    $message = 'Registration successful! Please check your email if email confirmation is enabled, then sign in.';
                    $messageType = 'success';

                    $fullName = '';
                    $email = '';
                    $phone = '';
                } else {
                    $errorCode = is_array($result)
                        ? (string) ($result['error_code'] ?? '')
                        : '';

                    $message = match ($errorCode) {
                        'user_already_exists' =>
                            'An account with this email may already exist. Please sign in or use another email.',
                        'weak_password' =>
                            'Please choose a stronger password.',
                        'invalid_email' =>
                            'Please enter a valid email address.',
                        default =>
                            'Registration could not be completed. Please check your details and try again.'
                    };

                    $messageType = 'error';
                }
            }

            curl_close($curl);
        }
    }

    // Generate a fresh token after every submission.
    if ($appSecret !== '') {
        $formToken = register_create_token($appSecret);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#090909">

    <title>Create Account | VELKORAN</title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<main class="auth-page">
    <section class="auth-card">

        <a href="index.php" class="auth-logo">
            VELKORAN<span>.</span>
        </a>

        <p class="section-label">JOIN THE SAFETY NETWORK</p>

        <h1>Create Your Account</h1>

        <p>
            Join VELKORAN and access your personal safety account.
        </p>

        <?php if ($message !== ''): ?>
            <div
                class="auth-message <?= register_escape($messageType) ?>"
                role="status"
            >
                <?= register_escape($message) ?>
            </div>
        <?php endif; ?>

        <?php if ($appSecret === ''): ?>
            <div class="auth-message error">
                Registration setup is incomplete. Please configure
                the APP_SECRET environment variable.
            </div>
        <?php else: ?>

        <form method="POST" action="register.php" autocomplete="on">

            <input
                type="hidden"
                name="form_token"
                value="<?= register_escape($formToken) ?>"
            >

            <label for="full_name">Full Name</label>
            <input
                type="text"
                id="full_name"
                name="full_name"
                maxlength="100"
                autocomplete="name"
                placeholder="Enter your full name"
                value="<?= register_escape($fullName) ?>"
                required
            >

            <label for="email">Email Address</label>
            <input
                type="email"
                id="email"
                name="email"
                maxlength="254"
                autocomplete="email"
                placeholder="Enter your email"
                value="<?= register_escape($email) ?>"
                required
            >

            <label for="phone">Phone Number</label>
            <input
                type="tel"
                id="phone"
                name="phone"
                maxlength="20"
                autocomplete="tel"
                placeholder="Enter your phone number"
                value="<?= register_escape($phone) ?>"
                required
            >

            <label for="password">Password</label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="8"
                autocomplete="new-password"
                placeholder="Create a password"
                required
            >

            <label for="confirm_password">Confirm Password</label>
            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                autocomplete="new-password"
                placeholder="Re-enter your password"
                required
            >

            <button type="submit" class="btn btn-primary">
                CREATE ACCOUNT
            </button>

        </form>

        <?php endif; ?>

        <p class="auth-footer">
            Already have an account?
            <a href="login.php">Sign In</a>
        </p>

        <a href="index.php" class="auth-back">
            ← Back to Home
        </a>

    </section>
</main>

</body>
</html>
