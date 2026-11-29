
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN AUTHENTICATION SYSTEM
|--------------------------------------------------------------------------
| Shared authentication and session security helpers.
*/

if (session_status() !== PHP_SESSION_ACTIVE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    $secureCookie = (
        isset($_SERVER['HTTPS']) &&
        $_SERVER['HTTPS'] !== 'off'
    );

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => $secureCookie,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Escape output before displaying user-provided text in HTML.
 */
function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

/**
 * Generate a CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Validate a submitted CSRF token.
 */
function verify_csrf(?string $token): bool
{
    if (
        !is_string($token) ||
        empty($_SESSION['csrf_token'])
    ) {
        return false;
    }

    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Require a valid CSRF token or stop the request.
 */
function require_csrf(): void
{
    $token = $_POST['csrf_token'] ?? null;

    if (!verify_csrf(is_string($token) ? $token : null)) {
        http_response_code(403);
        exit('Security verification failed. Please reload and try again.');
    }
}

/**
 * Check whether a user is authenticated.
 */
function is_logged_in(): bool
{
    return isset(
        $_SESSION['user_id'],
        $_SESSION['user_role']
    );
}

/**
 * Get the authenticated user's ID.
 */
function current_user_id(): ?int
{
    if (!is_logged_in()) {
        return null;
    }

    return filter_var(
        $_SESSION['user_id'],
        FILTER_VALIDATE_INT
    ) ?: null;
}

/**
 * Get the authenticated user's role.
 */
function current_user_role(): ?string
{
    if (!is_logged_in()) {
        return null;
    }

    $role = $_SESSION['user_role'];

    return is_string($role) ? $role : null;
}

/**
 * Require authentication.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /login.php');
        exit;
    }
}

/**
 * Require a specific role.
 *
 * Example:
 * require_role('admin');
 * require_role('police');
 */
function require_role(string $requiredRole): void
{
    require_login();

    if (!hash_equals(
        $requiredRole,
        (string) current_user_role()
    )) {
        http_response_code(403);
        exit('Access denied.');
    }
}

/**
 * Start a new authenticated session after successful login.
 *
 * Call this only after verifying the user's password
 * and account status against the database.
 */
function establish_login(int $userId, string $role): void
{
    if ($userId <= 0) {
        throw new InvalidArgumentException('Invalid user ID.');
    }

    $allowedRoles = ['user', 'admin', 'police'];

    if (!in_array($role, $allowedRoles, true)) {
        throw new InvalidArgumentException('Invalid user role.');
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $userId;
    $_SESSION['user_role'] = $role;
    $_SESSION['authenticated_at'] = time();

    // Rotate CSRF token after authentication.
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

/**
 * Destroy the authenticated session.
 */
function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => $params['secure'],
                'httponly' => $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]
        );
    }

    session_destroy();
}

/**
 * Password helpers.
 */
function hash_user_password(string $password): string
{
    if (strlen($password) < 8) {
        throw new InvalidArgumentException(
            'Password must contain at least 8 characters.'
        );
    }

    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_user_password(
    string $password,
    string $storedHash
): bool {
    return password_verify($password, $storedHash);
}
