
<?php
declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| VELKORAN AUTHENTICATION HELPERS
|--------------------------------------------------------------------------
*/

if (session_status() !== PHP_SESSION_ACTIVE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    $isHttps =
        (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
        (
            isset($_SERVER['HTTP_X_FORWARDED_PROTO']) &&
            strtolower($_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https'
        );

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

function e(?string $value): string
{
    return htmlspecialchars(
        $value ?? '',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    return (
        is_string($token) &&
        !empty($_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $token)
    );
}

function require_csrf(): void
{
    $token = $_POST['csrf_token'] ?? null;

    if (!verify_csrf(is_string($token) ? $token : null)) {
        http_response_code(403);
        exit('Security verification failed.');
    }
}

function is_logged_in(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['user_role']);
}

function current_user_id(): ?int
{
    if (!is_logged_in()) {
        return null;
    }

    $id = filter_var(
        $_SESSION['user_id'],
        FILTER_VALIDATE_INT
    );

    return $id !== false && $id > 0 ? $id : null;
}

function current_user_role(): ?string
{
    if (!is_logged_in()) {
        return null;
    }

    return is_string($_SESSION['user_role'])
        ? $_SESSION['user_role']
        : null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /login.php');
        exit;
    }
}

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

function establish_login(int $userId, string $role): void
{
    $allowedRoles = ['user', 'admin', 'police'];

    if (
        $userId <= 0 ||
        !in_array($role, $allowedRoles, true)
    ) {
        throw new InvalidArgumentException(
            'Invalid account information.'
        );
    }

    session_regenerate_id(true);

    $_SESSION['user_id'] = $userId;
    $_SESSION['user_role'] = $role;
    $_SESSION['authenticated_at'] = time();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(session_name(), '', [
            'expires' => time() - 42000,
            'path' => $params['path'],
            'secure' => $params['secure'],
            'httponly' => $params['httponly'],
            'samesite' => $params['samesite'] ?? 'Lax',
        ]);
    }

    session_destroy();
}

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
